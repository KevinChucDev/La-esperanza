<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'esp/customer/Home')->name('home');
Route::inertia('/menu', 'esp/customer/Menu')->name('menu');
Route::middleware('auth')->get('/dashboard', function () {
    return redirect()->route(
        request()->user()->role === 'admin' ? 'admin.dashboard' : 'menu'
    );
})->name('dashboard');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::inertia('/', 'esp/admin/Dashboard')->name('dashboard');
    });

require __DIR__.'/settings.php';

Route::inertia('/customize', 'esp/customer/Customize')->name('customize');
Route::inertia('/pedido', 'esp/customer/OrderReview')->name('pedido');
Route::inertia('/checkout', 'esp/customer/Checkout')->name('checkout');
Route::inertia('/confirmacion', 'esp/customer/Confirmation')->name('confirmacion');
Route::inertia('/cuenta', 'esp/customer/Account')->name('cuenta');