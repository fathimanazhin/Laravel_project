<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login',[AuthController::class,'showLogin']);

Route::post('/login',[AuthController::class,'login']);

Route::get('/dashboard',[AuthController::class,'dashboard']);