<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $filieres = Schema::hasTable('filieres') ? DB::table('filieres')->get() : collect();
    $annees = Schema::hasTable('annees_academiques') ? DB::table('annees_academiques')->get() : collect();

    $stats = [
        'pvs' => Schema::hasTable('pvs') ? DB::table('pvs')->count() : 0,
        'filieres' => $filieres->count(),
        'annees' => $annees->count(),
    ];

    return view('welcome', compact('filieres', 'annees', 'stats'));
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
