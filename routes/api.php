<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\AuthController;


Route::post('/register',[AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function(){

    Route::post('/cart/add',[CartController::class,'addToCart']);
    Route::get('/cart',[CartController::class,'viewcart']);
});

