<?php

use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EntreeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SortieController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return app(AuthenticatedSessionController::class)->create();
});

Route::middleware(['auth'])->group(function () {
    
    // Dashboard Unifié
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Entrée
    Route::get('/entree', [EntreeController::class, 'create'])->name('entree.create');
    Route::post('/entree', [EntreeController::class, 'store'])->name('entree.store');

    // Sortie
    Route::get('/sortie', [SortieController::class, 'index'])->name('sortie.index');
    Route::post('/sortie/{passage}', [SortieController::class, 'store'])->name('sortie.store');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::view('/graphe', 'graphe')->name('graphe');
});

// Admin uniquement
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/activities', ActivitiesController::class)->name('admin.activities');
});

require __DIR__.'/auth.php';
