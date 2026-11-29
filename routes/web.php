<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\CustomizeController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ConfirmationController;
use App\Http\Controllers\Customer\AccountController;


Route::inertia('/', 'esp/customer/Home')->name('home');
Route::get('/menu', MenuController::class)->name('menu');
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

Route::get('/customize', CustomizeController::class)->name('customize');
Route::inertia('/pedido', 'esp/customer/OrderReview')->name('pedido');
Route::inertia('/checkout', 'esp/customer/Checkout')->name('checkout');
Route::get('/confirmacion', ConfirmationController::class)->name('confirmacion');
Route::get('/cuenta', AccountController::class)->name('cuenta');
Route::post('/pedidos', [OrderController::class, 'store'])->name('orders.store');
