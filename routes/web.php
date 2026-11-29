<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PvDepotController;
use App\Http\Controllers\PvFichierController;
use Illuminate\Support\Facades\Route;

// Accueil : directement la page de connexion
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Tableau de bord (données réelles de la base)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dépôt des PV
    Route::get('/depot', [PvDepotController::class, 'create'])->name('depot.create');
    Route::post('/depot', [PvDepotController::class, 'store'])->name('depot.store');
    Route::delete('/depot/{pv}', [PvDepotController::class, 'destroy'])->name('depot.destroy');

    // PV supprimés (soft delete) et restauration
    Route::get('/depot/corbeille', [PvDepotController::class, 'corbeille'])->name('depot.corbeille');
    Route::patch('/depot/{id}/restaurer', [PvDepotController::class, 'restaurer'])->whereNumber('id')->name('depot.restaurer');

    // Aperçu et téléchargement
    Route::get('/pvs/{pv}/apercu', [PvFichierController::class, 'apercu'])->name('pv.apercu');
    Route::get('/pvs/{pv}/telecharger', [PvFichierController::class, 'telecharger'])->name('pv.telecharger');

    // Archives (consultation des PV)
    Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
    Route::get('/archive/{id}', [ArchiveController::class, 'show'])->whereNumber('id')->name('archive.show');
});

// Administration : comptes utilisateurs
// (les filières et les années académiques existent déjà : elles ne sont pas gérées ici)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
});

require __DIR__.'/auth.php';
