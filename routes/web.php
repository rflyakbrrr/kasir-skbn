<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Redirect root to kasir
Route::get('/', fn() => redirect()->route('kasir'));

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/kasir', [CashierController::class, 'index'])->name('kasir');
    Route::post('/kasir/transaksi', [CashierController::class, 'store'])->name('kasir.store');
    Route::get('/kasir/struk/{id}', [CashierController::class, 'struk'])->name('kasir.struk');

    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
});
