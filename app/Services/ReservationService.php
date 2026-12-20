<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Models\Dish;
use App\Models\Reservation;
use App\Models\ReservationItem;
use App\Models\Setting;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservationService
{
    public const BUFFER_MINUTES = 120;

    public function getAvailableTables(
        string $date,
        string $time,
        int $guestsCount,
        ?string $area = null,
        ?int $excludeReservationId = null
    ): Collection {
        $target = Carbon::createFromFormat('Y-m-d H:i', "{$date} {$this->normalizeTime($time)}");
        $windowStart = $target->copy()->subMinutes(self::BUFFER_MINUTES)->format('H:i:s');
        $windowEnd = $target->copy()->addMinutes(self::BUFFER_MINUTES)->format('H:i:s');

        $busyTableIds = Reservation::query()
            ->where('reservation_date', $date)
            ->whereNotNull('table_id')
            ->whereIn('status', [
                ReservationStatus::Pending->value,
                ReservationStatus::Confirmed->value,
            ])
            ->when($excludeReservationId, fn ($q) => $q->where('id', '!=', $excludeReservationId))
            ->whereBetween('reservation_time', [$windowStart, $windowEnd])
            ->pluck('table_id')
            ->unique()
            ->all();

        return Table::query()
            ->where('status', '!=', 'maintenance')
            ->where('capacity', '>=', $guestsCount)
            ->when($area && $area !== 'all', fn ($q) => $q->where('area', $area))
            ->whereNotIn('id', $busyTableIds)
            ->orderBy('area')
            ->orderBy('capacity')
            ->orderBy('code')
            ->get();
    }

    public function isTableAvailable(
        int $tableId,
        string $date,
        string $time,
        int $guestsCount,
        ?int $excludeReservationId = null
    ): bool {
        $table = Table::query()->lockForUpdate()->find($tableId);
        if (! $table || $table->status->value === 'maintenance' || $table->capacity < $guestsCount) {
            return false;
        }

        $target = Carbon::createFromFormat('Y-m-d H:i', "{$date} {$this->normalizeTime($time)}");
        $windowStart = $target->copy()->subMinutes(self::BUFFER_MINUTES)->format('H:i:s');
        $windowEnd = $target->copy()->addMinutes(self::BUFFER_MINUTES)->format('H:i:s');

        $conflict = Reservation::query()
            ->where('table_id', $tableId)
            ->where('reservation_date', $date)
            ->whereIn('status', [
                ReservationStatus::Pending->value,
                ReservationStatus::Confirmed->value,
            ])
            ->when($excludeReservationId, fn ($q) => $q->where('id', '!=', $excludeReservationId))
            ->whereBetween('reservation_time', [$windowStart, $windowEnd])
            ->exists();

        return ! $conflict;
    }

    public function createReservation(array $data, ?User $user): Reservation
    {
        return DB::transaction(function () use ($data, $user) {
            $tableId = ! empty($data['table_id']) ? (int) $data['table_id'] : null;
            $guestsCount = (int) $data['guests_count'];
            $date = $data['reservation_date'];
            $time = $this->normalizeTime($data['reservation_time']);

            if ($tableId !== null) {
                $ok = $this->isTableAvailable($tableId, $date, $time, $guestsCount);
                if (! $ok) {
                    throw new \RuntimeException('Bàn đã chọn không còn trống ở khung giờ này hoặc không đủ sức chứa.');
                }
            }

            $reservation = Reservation::create([
                'code' => 'RSV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'user_id' => $user?->id,
                'table_id' => $tableId,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? $user?->email,
                'reservation_date' => $date,
                'reservation_time' => $time . ':00',
                'guests_count' => $guestsCount,
                'area_preference' => $data['area_preference'] ?? 'indoor',
                'status' => ReservationStatus::Pending->value,
                'note' => $data['note'] ?? null,
            ]);

            if (! empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $dishId => $qty) {
                    $qty = (int) $qty;
                    if ($qty <= 0) {
                        continue;
                    }
                    $dish = Dish::query()->find($dishId);
                    if ($dish && $dish->is_available) {
                        ReservationItem::create([
                            'reservation_id' => $reservation->id,
                            'dish_id' => $dish->id,
                            'quantity' => min(50, $qty),
                            'unit_price' => $dish->effective_price,
                        ]);
                    }
                }
            }

            return $reservation->load(['table', 'items.dish']);
        });
    }

    public function updateStatusAndTable(
        Reservation $reservation,
        ReservationStatus $newStatus,
        ?int $tableId = null
    ): Reservation {
        return DB::transaction(function () use ($reservation, $newStatus, $tableId) {
            $locked = Reservation::query()->lockForUpdate()->findOrFail($reservation->id);
            $targetTableId = $tableId ?? $locked->table_id;

            if (in_array($newStatus, [ReservationStatus::Pending, ReservationStatus::Confirmed], true) && $targetTableId) {
                $timeShort = substr((string) $locked->reservation_time, 0, 5);
                $ok = $this->isTableAvailable(
                    $targetTableId,
                    $locked->reservation_date->format('Y-m-d'),
                    $timeShort,
                    $locked->guests_count,
                    $locked->id
                );
                if (! $ok) {
                    throw new \RuntimeException('Bàn được gán đang trùng lịch với đặt bàn khác.');
                }
            }

            $locked->table_id = $targetTableId;
            $locked->status = $newStatus;
            $locked->save();

            return $locked->load(['table', 'items.dish']);
        });
    }

    public function canCancelByCustomer(Reservation $reservation): array
    {
        if (! in_array($reservation->status, [ReservationStatus::Pending, ReservationStatus::Confirmed], true)) {
            return [false, 'Đặt bàn ở trạng thái này không thể hủy.'];
        }

        $hoursLimit = max(0, (int) Setting::getValue('cancel_reservation_hours', '2'));
        $timeShort = substr((string) $reservation->reservation_time, 0, 5);
        $slotTime = Carbon::createFromFormat('Y-m-d H:i', $reservation->reservation_date->format('Y-m-d') . ' ' . $timeShort);

        if (now()->diffInMinutes($slotTime, false) < ($hoursLimit * 60)) {
            return [false, "Chỉ được hủy đặt bàn trước giờ hẹn tối thiểu {$hoursLimit} giờ."];
        }

        return [true, 'OK'];
    }

    public function cancelByCustomer(Reservation $reservation): Reservation
    {
        [$canCancel, $message] = $this->canCancelByCustomer($reservation);
        if (! $canCancel) {
            throw new \RuntimeException($message);
        }

        return DB::transaction(function () use ($reservation) {
            $locked = Reservation::query()->lockForUpdate()->findOrFail($reservation->id);
            $locked->status = ReservationStatus::Cancelled;
            $locked->save();

            return $locked;
        });
    }

    private function normalizeTime(string $time): string
    {
        return substr(trim($time), 0, 5);
    }
}