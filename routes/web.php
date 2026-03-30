<?php

use App\Http\Controllers\AuthController;
use App\Livewire\Dashboard;
use App\Livewire\Products\ProductIndex;
use App\Livewire\Tables\TableIndex;
use App\Livewire\Orders\OrderDetail;
use App\Livewire\Closings\DayClosingIndex;
use App\Livewire\Users\UserIndex;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rutas protegidas
Route::middleware('auth')->group(function () {

    Route::get('/', Dashboard::class)->name('dashboard');

    // Mesas y órdenes (mesero y admin)
    Route::get('/mesas', TableIndex::class)->name('tables.index');
    Route::get('/mesas/{table}/orden', OrderDetail::class)->name('orders.detail');

    // Solo admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/productos', ProductIndex::class)->name('products.index');
        Route::get('/usuarios', UserIndex::class)->name('users.index');
        Route::get('/cierre-dia', DayClosingIndex::class)->name('closing.index');
    });
});
