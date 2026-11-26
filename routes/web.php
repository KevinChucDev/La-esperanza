<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Esp/Costumer/Home')->name('home');
Route::inertia('/menu', 'Esp/Costumer/Menu')->name('menu');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';