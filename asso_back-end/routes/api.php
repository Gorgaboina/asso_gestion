<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\AuthController;
/*
|-------------------------j-------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/
// 🔐 AUTH
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 🔒 PROTÉGÉ
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // 📊 Transactions
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::post('/transactions', [TransactionController::class, 'store']);

    // 💰 Solde financier
    Route::get('/solde', [TransactionController::class, 'solde']);

    Route::get('/stats-mensuelles', [TransactionController::class, 'statsMensuelles']);
});