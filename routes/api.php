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

    Route::get('/camions-presents', [App\Http\Controllers\CamionsPresentController::class, 'apiIndex']);

    // GPS & Cartographie
    Route::get('/gps/positions', [App\Http\Controllers\CartoController::class, 'getPositions']);
    
    // Statistiques
    Route::get('/stats/flux', [App\Http\Controllers\StatsController::class, 'flux']);
    Route::get('/stats/motifs', [App\Http\Controllers\StatsController::class, 'motifs']);
    Route::get('/stats/sejour', [App\Http\Controllers\StatsController::class, 'sejour']);
});
