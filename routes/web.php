<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['web'])->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/dashboard', [AuthController::class, 'dashboard']);

    Route::resource('products', ProductController::class);

    Route::resource('customers', CustomerController::class);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('orders', OrderController::class);

});