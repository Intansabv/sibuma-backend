<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PendapatanController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // Pendapatan
    Route::get('/pendapatan', [PendapatanController::class, 'index']);
    Route::post('/pendapatan', [PendapatanController::class, 'store']);
    Route::get('/pendapatan/statistics', [PendapatanController::class, 'statistics']);
    Route::get('/pendapatan/{id}', [PendapatanController::class, 'show']);
    Route::put('/pendapatan/{id}', [PendapatanController::class, 'update']);
    Route::delete('/pendapatan/{id}', [PendapatanController::class, 'destroy']);
});
