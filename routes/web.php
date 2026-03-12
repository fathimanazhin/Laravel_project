<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

Route::get('/', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['web'])->group(function () {

    Route::get('/dashboard', [AuthController::class, 'dashboard']);

    Route::resource('products', ProductController::class);

});