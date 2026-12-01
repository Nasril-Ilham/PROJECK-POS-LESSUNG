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
    Route::get('/kelola-menu', KelolaMenuController::class)
        ->middleware('can:manage-menu')
        ->name('menu.manage');
    Route::get('/riwayat', RiwayatController::class)->name('riwayat.index');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
