<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EntreeController;

// Route d'authentification publique
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées par le token
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/entree', [EntreeController::class, 'store']);
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
