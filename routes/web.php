<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;

// --- Akses Pembeli (Public) ---
Route::get('/', [BuyerController::class, 'index'])->name('home-page'); 
Route::get('/catalog', [BuyerController::class, 'index'])->name('home');
Route::get('/product/{id}', [BuyerController::class, 'show'])->name('product.detail');
Route::post('/order/{id}', [BuyerController::class, 'storeOrder'])->name('order.store');

// --- Auth Admin ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute pelengkap agar template login penguji tidak error
Route::get('/register', [AuthController::class, 'showLogin'])->name('register');

// --- Halaman Khusus Admin (Protected) ---
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
});