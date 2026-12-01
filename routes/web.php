<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelolaMenuController;
use App\Http\Controllers\MenuKasirController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login/admin')->name('home');
Route::get('/dashboard', DashboardController::class)->name('dashboard');
Route::get('/menu', MenuKasirController::class)->name('menu.index');
Route::get('/kelola-menu', KelolaMenuController::class)->name('menu.manage');
Route::get('/riwayat', RiwayatController::class)->name('riwayat.index');

Route::redirect('/login', '/login/kasir')->name('login');

Route::view('/design-system', 'design-system.design-system');

Route::view('/login/kasir', 'auth.login_kasir')->name('login.kasir');
Route::view('/login/admin', 'auth.login_admin')->name('login.admin');
