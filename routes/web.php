<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::view('/', 'dashboard')->name('dashboard');

Route::view('/login', 'auth.login')->name('login');
