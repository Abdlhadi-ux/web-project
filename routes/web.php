<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// ── Homepage ──────────────────────────────────────────────────────
Route::get('/', function () {
    $products = Product::with('category')
        ->orderByDesc('is_featured')
        ->orderByDesc('price')
        ->get();
    return view('home', compact('products'));
})->name('home');

// ── Products ──────────────────────────────────────────────────────
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// ── Cart ──────────────────────────────────────────────────────────
Route::get('/cart',                  [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add',             [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}',    [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}',   [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear',           [CartController::class, 'clear'])->name('cart.clear');

// ── Auth ──────────────────────────────────────────────────────────
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register']);
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

// ── Admin (requires role === 1) ───────────────────────────────────
Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/dashboard',          [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/products',          [AdminController::class, 'store'])->name('admin.products.store');
    Route::delete('/products/{id}',   [AdminController::class, 'destroy'])->name('admin.products.destroy');
});
