<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::view('users', 'users')->middleware('role:admin')->name('users.index');
    Route::view('settings', 'settings')->middleware('role:admin')->name('settings.index');
});

require __DIR__.'/settings.php';
