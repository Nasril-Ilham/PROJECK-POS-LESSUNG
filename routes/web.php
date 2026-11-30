<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::redirect('/login', '/login/kasir')->name('login');

Route::view('/design-system', 'design-system');

Route::view('/login/kasir', 'login_kasir')->name('login.kasir');
Route::view('/login/admin', 'login_admin')->name('login.admin');
