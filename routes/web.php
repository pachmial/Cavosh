<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

// ── Customer Auth (tidak perlu login Laravel) ────────────────
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Customer Routes (dijaga pakai session 'is_customer') ─────
Route::middleware(['customer.session'])->group(function () {
    Route::get('/menu', [MenuController::class, 'index'])->name('menu');
    Route::get('/menu/data', [MenuController::class, 'getData'])->name('menu.data');
    Route::get('/order/confirm', [OrderController::class, 'confirm'])->name('order.confirm');
    Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
    Route::get('/order/{id}/detail', [OrderController::class, 'detail'])->name('order.detail');
    Route::get('/order/{id}/qr', [OrderController::class, 'qrPage'])->name('order.qr');
    Route::get('/order/{id}/receipt', [OrderController::class, 'receipt'])->name('order.receipt');
    Route::get('/order/{id}/status', [OrderController::class, 'checkStatus'])->name('order.status');
});

// ── Admin Auth ───────────────────────────────────────────────
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
Route::get('/admin/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');

// ── Admin Routes (dijaga pakai session 'is_admin') ───────────
Route::prefix('admin')->middleware(['admin.session'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/menu', [AdminController::class, 'menu'])->name('admin.menu');
    Route::post('/menu', [AdminController::class, 'storeMenu'])->name('admin.menu.store');
    Route::put('/menu/{id}', [AdminController::class, 'updateMenu'])->name('admin.menu.update');
    Route::delete('/menu/{id}', [AdminController::class, 'deleteMenu'])->name('admin.menu.delete');
    Route::put('/order/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.order.status');
});
