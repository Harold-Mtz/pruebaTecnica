<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);

Route::middleware('auth:api')->group(function () {
    Route::apiResource('users', UserController::class);
    Route::get('me',[AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
});
