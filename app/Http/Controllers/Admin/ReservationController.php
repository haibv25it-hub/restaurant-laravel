<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Table;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct(private readonly ReservationService $reservationService) {}

    public function index(Request $request): View
    {
        $query = Reservation::query()->with(['table', 'items.dish']);

        if ($date = $request->string('date')->trim()->toString()) {
            $query->whereDate('reservation_date', $date);
        }
        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }
        if ($q = $request->string('q')->trim()->toString()) {
            $query->where(function ($sub) use ($q) {
                $sub->where('code', 'like', "%{$q}%")
                    ->orWhere('customer_phone', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%");
            });
        }

        $reservations = $query->latest()->paginate(15)->withQueryString();
        $tables = Table::query()->orderBy('area')->orderBy('code')->get();

        $mapDate = $date ?: now()->toDateString();
        $busyTableIds = Reservation::query()
            ->whereDate('reservation_date', $mapDate)
            ->whereNotNull('table_id')
            ->whereIn('status', [ReservationStatus::Pending->value, ReservationStatus::Confirmed->value])
            ->pluck('table_id')
            ->flip();

        return view('admin.reservations.index', compact('reservations', 'tables', 'mapDate', 'busyTableIds'));
    }

    public function updateStatus(Request $request, Reservation $reservation): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string'],
            'table_id' => ['nullable', 'integer', 'exists:tables,id'],
        ]);

        $newStatus = ReservationStatus::tryFrom($validated['status']);
        if (! $newStatus) {
            return response()->json(['success' => false, 'message' => 'Trạng thái không hợp lệ.', 'data' => null], 422);
        }

        try {
            $updated = $this->reservationService->updateStatusAndTable(
                $reservation,
                $newStatus,
                isset($validated['table_id']) ? (int) $validated['table_id'] : null
            );

            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật đặt bàn sang: ' . $newStatus->label(),
                'data' => [
                    'status' => $updated->status->value,
                    'label' => $updated->status->label(),
                    'table_code' => $updated->table?->code,
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage(), 'data' => null], 422);
        }
    }
}