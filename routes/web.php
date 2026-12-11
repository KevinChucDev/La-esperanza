
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\CustomizeController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ConfirmationController;
use App\Http\Controllers\Customer\AccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\SalesController;
use App\Http\Controllers\Admin\ReportController;

Route::inertia('/', 'esp/customer/Home')->name('home');

Route::get('/menu', MenuController::class)->name('menu');

Route::middleware('auth')->get('/dashboard', function () {
    return redirect()->route(
        request()->user()->role === 'admin' ? 'admin.dashboard' : 'menu'
    );
})->name('dashboard');

// Rutas administrativas
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        // Productos
        Route::get('/productos', [ProductController::class, 'index'])->name('products.index');
        Route::post('/productos', [ProductController::class, 'store'])->name('products.store');
        Route::put('/productos/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/productos/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Extras
        Route::post('/extras', [ProductController::class, 'storeExtra'])->name('extras.store');
        Route::put('/extras/{extra}', [ProductController::class, 'updateExtra'])->name('extras.update');
        Route::delete('/extras/{extra}', [ProductController::class, 'destroyExtra'])->name('extras.destroy');

        // Existencias
        Route::get('/existencias', [InventoryController::class, 'index'])
            ->name('inventory.index');

        Route::put('/existencias/{product}', [InventoryController::class, 'update'])
            ->name('inventory.update');

        Route::put('/existencias/presentacion/{variant}', [InventoryController::class, 'updateVariant'])
            ->name('inventory.variants.update');

        Route::put('/existencias/extra/{extra}', [InventoryController::class, 'updateExtra'])
        ->name('inventory.extras.update');

        // Ventas
        Route::get('/ventas', [SalesController::class, 'index'])
        ->name('sales.index');

        Route::put('/ventas/{order}', [SalesController::class, 'update'])
        ->name('sales.update');

        // Reportes
        Route::get('/reportes', [ReportController::class, 'index'])
        ->name('reports.index');
    });

require __DIR__.'/settings.php';

// Rutas de clientes
Route::get('/customize', CustomizeController::class)->name('customize');

Route::inertia('/pedido', 'esp/customer/OrderReview')->name('pedido');

Route::inertia('/checkout', 'esp/customer/Checkout')->name('checkout');
Route::get('/confirmacion', ConfirmationController::class)->name('confirmacion');

Route::get('/cuenta', AccountController::class)->name('cuenta');

Route::get('/cuenta/pedidos/{order}/ticket', [AccountController::class, 'ticket'])
    ->middleware('auth')
    ->name('cuenta.orders.ticket');
Route::get('/cuenta', AccountController::class)->name('cuenta');

Route::post('/pedidos', [OrderController::class, 'store'])->name('orders.store');
