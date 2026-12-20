<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::query()->pluck('value', 'key');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $keys = [
            'restaurant_name',
            'restaurant_phone',
            'restaurant_address',
            'opening_hours',
            'shipping_fee',
            'cancel_reservation_hours',
            'bank_name',
            'bank_account',
            'bank_holder',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::updateOrCreate(['key' => $key], ['value' => (string) $request->input($key)]);
            }
        }

        return back()->with('success', 'Đã lưu cấu hình nhà hàng.');
    }
}