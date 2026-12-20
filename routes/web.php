<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DishController as AdminDishController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\TableController as AdminTableController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\Frontend\AccountController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\MenuController;
use App\Http\Controllers\Frontend\ReservationController;
use App\Http\Controllers\Frontend\ReviewController;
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

// Liên hệ
Route::get('/lien-he', [ContactController::class, 'create'])->name('contact.create');
Route::post('/lien-he', [ContactController::class, 'store'])->name('contact.store');

// Tài khoản khách hàng & Đánh giá
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [AccountController::class, 'editProfile'])->name('profile.edit');
    Route::patch('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');

    Route::prefix('tai-khoan')->name('account.')->group(function () {
        Route::get('/don-hang', [AccountController::class, 'orders'])->name('orders');
        Route::get('/dat-ban', [AccountController::class, 'reservations'])->name('reservations');
        Route::post('/dat-ban/{reservation}/huy', [AccountController::class, 'cancelReservation'])->name('reservations.cancel');
    });

    Route::post('/mon-an/{dish}/danh-gia', [ReviewController::class, 'store'])->name('reviews.store');
});

// Staff & Admin
Route::middleware(['auth', 'active', 'role:admin,staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('orders/{order}/pdf', [AdminOrderController::class, 'exportPdf'])->name('orders.pdf');

    Route::get('reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::patch('reservations/{reservation}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.status');
});

// Admin Only
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('categories/{id}/restore', [AdminCategoryController::class, 'restore'])->name('categories.restore');
    Route::resource('categories', AdminCategoryController::class)->except('show');

    Route::post('dishes/{id}/restore', [AdminDishController::class, 'restore'])->name('dishes.restore');
    Route::resource('dishes', AdminDishController::class)->except('show');

    Route::resource('tables', AdminTableController::class)->except('show');
    Route::resource('vouchers', AdminVoucherController::class)->except('show');

    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}', [AdminUserController::class, 'update'])->name('users.update');

    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';