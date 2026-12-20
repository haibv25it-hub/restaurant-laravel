<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(private readonly ReservationService $reservationService) {}

    public function editProfile(Request $request): View
    {
        return view('frontend.account.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
        ]);

        $request->user()->update($validated);

        return back()->with('success', 'Đã cập nhật hồ sơ cá nhân.');
    }

    public function orders(Request $request): View
    {
        $orders = Order::query()
            ->with(['items.dish', 'statusHistories'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('frontend.account.orders', compact('orders'));
    }

    public function reservations(Request $request): View
    {
        $reservations = Reservation::query()
            ->with(['table', 'items.dish'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('frontend.account.reservations', compact('reservations'));
    }

    public function cancelReservation(Request $request, Reservation $reservation): RedirectResponse
    {
        abort_if($reservation->user_id !== $request->user()->id, 403);

        try {
            $this->reservationService->cancelByCustomer($reservation);

            return back()->with('success', "Đã hủy đặt bàn {$reservation->code}.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}