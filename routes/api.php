<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SmartphoneController;
use Illuminate\Support\Facades\Route;

// Public Endpoints
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/smartphones', [SmartphoneController::class, 'index']);
Route::get('/smartphones/{id}', [SmartphoneController::class, 'show']);

// Protected Endpoints
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/smartphones', [SmartphoneController::class, 'store']);
    Route::put('/smartphones/{id}', [SmartphoneController::class, 'update']);
    Route::patch('/smartphones/{id}', [SmartphoneController::class, 'update']);
    Route::delete('/smartphones/{id}', [SmartphoneController::class, 'destroy']);
});