<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Guest auth routes
Route::middleware('guest')->group(function () {
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// API routes for categories and transactions
Route::middleware('auth:sanctum')->group(function () {
Route::post('logout', [AuthenticatedSessionController::class, 'destroy']);
Route::get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::apiResource('categories', CategoryController::class);
Route::apiResource('transactions', TransactionController::class);
});