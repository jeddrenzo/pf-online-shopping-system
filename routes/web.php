<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Redirect root to shop
Route::redirect('/', '/shop');

// Dashboard - uses the DashboardController
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Route::get('/login', function () {
//     return view('auth.login');
// }); // WEEK 2 EXAMPLE but without controller

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('auth.login')
    ->middleware('guest'); // Redirects logged-in users away
Route::post('/login', [AuthController::class, 'login'])
    ->name('auth.login.post')
    ->middleware('guest');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('auth.register')
    ->middleware('guest'); // Redirects logged-in users away
Route::post('/register', [AuthController::class, 'register'])
    ->name('auth.register.post')
    ->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('auth.logout');

// Password Reset Routes - Forgot password only (decorative)
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
    ->name('password.request')
    ->middleware('guest');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])
    ->name('password.email')
    ->middleware('guest');

// Email verification routes removed for demonstration

// Public shop page - anyone can browse (no auth required)
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/product-details/{slug}', [ShopController::class, 'show'])->name('shop.show');

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index')->middleware('auth');
// IMPORTANT: Specific routes (with "add") must come BEFORE general routes ({productId})
Route::get('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::put('/cart/{productId}', [CartController::class, 'update'])->name('cart.update')->middleware('auth');
Route::delete('/cart/{productId}', [CartController::class, 'remove'])->name('cart.remove')->middleware('auth');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear')->middleware('auth');

// Checkout routes - require authentication
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index')->middleware('auth');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process')->middleware('auth');
Route::get('/checkout/success/{orderId}', [CheckoutController::class, 'success'])->name('checkout.success')->middleware('auth');

Route::resource('/product', ProductController::class)
    ->middleware(['auth', 'admin']);
