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

    // Camions présents
    Route::get('/camions-presents', [App\Http\Controllers\CamionsPresentController::class, 'index'])->name('camions-presents');

    // Entrée
    Route::get('/entree', [EntreeController::class, 'create'])->name('entree.create');
    Route::post('/entree', [EntreeController::class, 'store'])->name('entree.store');
    Route::get('/api/creneaux/{matricule}', [EntreeController::class, 'getCreneau']);

    // Sortie
    Route::get('/sortie', [SortieController::class, 'index'])->name('sortie.index');
    Route::post('/sortie/{passage}', [SortieController::class, 'store'])->name('sortie.store');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin uniquement ou permissions spécifiques
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/activites', [\App\Http\Controllers\ActiviteController::class, 'index'])
        ->middleware('role:voir activictés')
        ->name('admin.activities');

    Route::get('/cartographie', [\App\Http\Controllers\CartoController::class, 'index'])
        ->middleware('role:voir cartographie')
        ->name('admin.cartographie');

    Route::get('/dashboard', [\App\Http\Controllers\StatsDashboardController::class, 'index'])
        ->middleware('role:voir dashbord')
        ->name('admin.dashboard');

    Route::get('/api/dashboard-stats', [\App\Http\Controllers\StatsDashboardController::class, 'getStats'])
        ->middleware('role:voir dashbord');

    Route::get('/comptes', [\App\Http\Controllers\AccountController::class, 'index'])
        ->middleware('role:voir compte')
        ->name('admin.comptes');

    Route::patch('/comptes/{user}/status', [\App\Http\Controllers\AccountController::class, 'updateStatus'])
        ->middleware('role:voir compte')
        ->name('admin.comptes.status');

    Route::patch('/comptes/{user}/roles', [\App\Http\Controllers\AccountController::class, 'updateRoles'])
        ->middleware('role:voir compte')
        ->name('admin.comptes.roles');
});

// Alertes Admin (Sans préfixe admin selon la consigne, mais avec middleware role:admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/alertes', [\App\Http\Controllers\AlertesController::class, 'index'])->name('alertes.index');
    Route::patch('/alertes/{id}/lire', [\App\Http\Controllers\AlertesController::class, 'marquerCommeLue'])->name('alertes.lire');
});

// Endpoint AJAX pour le compte d'alertes (accessible aux admins ou agents, ou juste admin ?)
// La consigne dit "Dans le menu hamburger du tableau de bord...". Le dashboard est pour les deux, mais les alertes sont-elles admin only ?
// On restreint au auth normal, la méthode count() retournera des alertes (qui sont générales).
Route::middleware(['auth'])->group(function () {
    Route::get('/api/alertes/count', [\App\Http\Controllers\AlertesController::class, 'count']);
});

require __DIR__.'/auth.php';
