<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreReservationRequest;
use App\Models\Dish;
use App\Models\Reservation;
use App\Models\Setting;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct(private readonly ReservationService $reservationService) {}

    public function create(): View
    {
        $dishes = Dish::query()
            ->with('category')
            ->where('is_available', true)
            ->orderBy('name')
            ->get();

        $cancelHours = (int) Setting::getValue('cancel_reservation_hours', '2');

        return view('frontend.reservations.create', compact('dishes', 'cancelHours'));
    }

    public function checkAvailability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'guests_count' => ['required', 'integer', 'min:1', 'max:30'],
            'area_preference' => ['nullable', 'string', 'in:all,indoor,vip,outdoor'],
        ]);

        $tables = $this->reservationService->getAvailableTables(
            $validated['reservation_date'],
            $validated['reservation_time'],
            (int) $validated['guests_count'],
            $validated['area_preference'] ?? 'all'
        );

        return response()->json([
            'success' => true,
            'message' => $tables->isEmpty()
                ? 'Không còn bàn trống phù hợp khung giờ này.'
                : 'Tìm thấy ' . $tables->count() . ' bàn trống.',
            'data' => [
                'tables' => $tables->map(fn ($t) => [
                    'id' => $t->id,
                    'code' => $t->code,
                    'name' => $t->name,
                    'area' => $t->area,
                    'capacity' => $t->capacity,
                ])->values(),
            ],
        ]);
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        try {
            $reservation = $this->reservationService->createReservation($request->validated(), $request->user());

            return redirect()->route('reservations.success', $reservation->code)
                ->with('success', "Đặt bàn thành công! Mã đặt bàn: {$reservation->code}");
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function success(string $code): View
    {
        $reservation = Reservation::query()
            ->with(['table', 'items.dish'])
            ->where('code', $code)
            ->firstOrFail();

        return view('frontend.reservations.success', compact('reservation'));
    }
}