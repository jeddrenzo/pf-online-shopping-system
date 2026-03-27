<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Public routes - anyone can access without logging in
Route::get('/products', [ProductController::class, 'index']);
Route::post('/users/login', [AuthController::class, 'apiLogin']);

// Protected routes - require authentication (user must be logged in)
Route::post('/orders', [CheckoutController::class, 'store'])
    ->middleware('auth:api');
