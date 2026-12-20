<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DishController as AdminDishController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\TableController as AdminTableController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\MenuController;
use App\Http\Controllers\Frontend\ReservationController;
use Illuminate\Support\Facades\Route;

// Frontend
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/thuc-don', [MenuController::class, 'index'])->name('menu.index');
Route::get('/thuc-don/ajax', [MenuController::class, 'filterAjax'])->name('menu.ajax');
Route::get('/mon-an/{slug}', [MenuController::class, 'show'])->name('menu.show');

// Giỏ hàng Ajax
Route::prefix('gio-hang')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/them', [CartController::class, 'add'])->name('add');
    Route::patch('/cap-nhat', [CartController::class, 'update'])->name('update');
    Route::delete('/xoa', [CartController::class, 'remove'])->name('remove');
});

// Checkout & Voucher
Route::get('/dat-mon', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/dat-mon', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/voucher/ap-dung', [CheckoutController::class, 'applyVoucher'])->name('voucher.apply');
Route::get('/dat-mon/thanh-cong/{orderCode}', [CheckoutController::class, 'success'])->name('checkout.success');

// Đặt bàn Ajax
Route::prefix('dat-ban')->name('reservations.')->group(function () {
    Route::get('/', [ReservationController::class, 'create'])->name('create');
    Route::post('/kiem-tra-ban', [ReservationController::class, 'checkAvailability'])->name('check');
    Route::post('/', [ReservationController::class, 'store'])->name('store');
    Route::get('/thanh-cong/{code}', [ReservationController::class, 'success'])->name('success');
});

// Route tạm cho GĐ 6
Route::get('/lien-he', fn () => redirect()->route('home'))->name('contact.create');

Route::middleware(['auth', 'active'])->group(function () {
    Route::prefix('tai-khoan')->name('account.')->group(function () {
        Route::get('/don-hang', fn () => redirect()->route('home'))->name('orders');
        Route::get('/dat-ban', fn () => redirect()->route('home'))->name('reservations');
    });
    Route::get('/profile', fn () => redirect()->route('home'))->name('profile.edit');
});

// Staff & Admin: Đơn hàng & Đặt bàn
Route::middleware(['auth', 'active', 'role:admin,staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.orders.index'))->name('dashboard');

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('orders/{order}/pdf', [AdminOrderController::class, 'exportPdf'])->name('orders.pdf');

    Route::get('reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::patch('reservations/{reservation}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.status');
});

// Admin CRUD
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('categories/{id}/restore', [AdminCategoryController::class, 'restore'])->name('categories.restore');
    Route::resource('categories', AdminCategoryController::class)->except('show');

    Route::post('dishes/{id}/restore', [AdminDishController::class, 'restore'])->name('dishes.restore');
    Route::resource('dishes', AdminDishController::class)->except('show');

    Route::resource('tables', AdminTableController::class)->except('show');

    // Route tạm cho GĐ 6
    Route::get('vouchers', fn () => redirect()->route('admin.orders.index'))->name('vouchers.index');
    Route::get('users', fn () => redirect()->route('admin.orders.index'))->name('users.index');
    Route::get('reports', fn () => redirect()->route('admin.orders.index'))->name('reports.index');
    Route::get('settings', fn () => redirect()->route('admin.orders.index'))->name('settings.index');
});

require __DIR__.'/auth.php';