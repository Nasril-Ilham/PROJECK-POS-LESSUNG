<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelolaMenuController;
use App\Http\Controllers\MenuKasirController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login/admin')->name('home');
Route::post('/login/admin', [AuthController::class, 'authenticateAdmin'])
    ->middleware('throttle:login')
    ->name('login.admin.store');
Route::post('/login/kasir', [AuthController::class, 'authenticateCashier'])
    ->middleware('throttle:login')
    ->name('login.kasir.store');

Route::redirect('/login', '/login/kasir')->name('login');

Route::view('/design-system', 'design-system.design-system');

Route::view('/login/kasir', 'auth.login_kasir')->name('login.kasir');
Route::view('/login/admin', 'auth.login_admin')->name('login.admin');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->middleware('can:view-dashboard')
        ->name('dashboard');
    Route::get('/menu', MenuKasirController::class)->name('menu.index');
    Route::post('/orders', [MenuKasirController::class, 'store'])->name('orders.store');
    Route::middleware('can:manage-menu')->group(function () {
        Route::get('/kelola-menu', KelolaMenuController::class)->name('menu.manage');
        Route::post('/kelola-menu', [KelolaMenuController::class, 'store'])->name('menu.store');
        Route::put('/kelola-menu/{menu}', [KelolaMenuController::class, 'update'])->name('menu.update');
        Route::delete('/kelola-menu/{menu}', [KelolaMenuController::class, 'destroy'])->name('menu.destroy');
    });
    Route::get('/riwayat', RiwayatController::class)->name('riwayat.index');
    Route::patch('/riwayat/{order}/complete', [RiwayatController::class, 'complete'])
        ->name('riwayat.complete');
    Route::delete('/riwayat/{order}', [RiwayatController::class, 'destroy'])
        ->middleware('can:manage-order-history')
        ->name('riwayat.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
