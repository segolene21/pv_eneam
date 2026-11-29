<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ===== TEMPORAIRE (personne 3) : données fictives, à supprimer quand PvController existera =====
$fauxFilieres = function () {
    return collect([
        (object) ['id' => 1, 'nom' => 'Informatique de Gestion', 'code' => 'IG'],
        (object) ['id' => 2, 'nom' => 'Planification', 'code' => 'PLAN'],
    ]);
};
$fauxPvs = function () use ($fauxFilieres) {
    $f = $fauxFilieres();
    $ig = $f[0];
    $plan = $f[1];

    // Un PV par filière et par année, avec le nombre de consultations et de téléchargements
    $pvs = collect([
        (object) ['id' => 1, 'filiere' => $ig,   'annee' => '2023-2024', 'niveau' => 'L3', 'vues' => 45,  'telechargements' => 12, 'created_at' => now()->subDays(300)],
        (object) ['id' => 2, 'filiere' => $ig,   'annee' => '2024-2025', 'niveau' => 'L3', 'vues' => 120, 'telechargements' => 38, 'created_at' => now()->subDays(10)],
        (object) ['id' => 3, 'filiere' => $plan, 'annee' => '2022-2023', 'niveau' => 'L3', 'vues' => 18,  'telechargements' => 5,  'created_at' => now()->subDays(600)],
        (object) ['id' => 4, 'filiere' => $plan, 'annee' => '2024-2025', 'niveau' => 'L3', 'vues' => 87,  'telechargements' => 41, 'created_at' => now()->subDays(5)],
    ]);

    // Règle d'accès : un chef et un enseignant ne voient que leur filière
    if (in_array(auth()->user()->role, ['chef_departement', 'enseignant'])) {
        $pvs = $pvs->where('filiere.id', auth()->user()->filiere_id);
    }

    return $pvs;
};

Route::redirect('/', '/login');
// Tableau de bord : admin et chef de département seulement
Route::middleware('auth')->get('/dashboard', function () use ($fauxPvs, $fauxFilieres) {
    $user = auth()->user();

    // L'enseignant lit les PV : il n'a pas de tableau de bord
    if ($user->role === 'enseignant') {
        return redirect()->route('pvs.parcourir');
    }

    $pvs = $fauxPvs();

    // Années attendues pour le suivi des dépôts
    $annees = collect(['2024-2025', '2023-2024', '2022-2023']);

    $filieres = $fauxFilieres()
        ->when($user->role === 'chef_departement',
            fn ($c) => $c->where('id', $user->filiere_id))
        ->values();

    // Nombre de cases « manquant » dans le suivi
    $manquants = $filieres->sum(fn ($f) => $annees->count()
        - $pvs->where('filiere.id', $f->id)->pluck('annee')->unique()->intersect($annees)->count());

    return view('dashboard', [
        'pvs'       => $pvs,
        'filieres'  => $filieres,
        'annees'    => $annees,
        'manquants' => $manquants,
        // Chiffres réservés à l'admin
        'nbComptes' => $user->role === 'admin' ? \App\Models\User::count() : null,
        'nbMdp'     => $user->role === 'admin' ? \App\Models\User::where('must_change_password', true)->count() : null,
    ]);
})->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
});

require __DIR__.'/auth.php';

// ===== TEMPORAIRE (personne 3) : routes de consultation, à remplacer par PvController =====
Route::middleware('auth')->get('/pvs/parcourir', function (Request $request) use ($fauxPvs, $fauxFilieres) {
    $tous = $fauxPvs();

    $pvs = $tous
        ->when($request->input('filiere'), fn ($c, $v) => $c->where('filiere.id', (int) $v))
        ->when($request->input('annee'),   fn ($c, $v) => $c->where('annee', $v))
        ->when($request->input('niveau'),  fn ($c, $v) => $c->where('niveau', $v));

    return view('pvs.parcourir', [
        'pvs'      => $pvs->sortByDesc('annee')->values(),
        'filieres' => $fauxFilieres(),
        'annees'   => $tous->pluck('annee')->unique()->sortDesc()->values(),
        'niveaux'  => $tous->pluck('niveau')->unique()->sort()->values(),
    ]);
})->name('pvs.parcourir');

Route::middleware('auth')->get('/pvs/{id}', function ($id) use ($fauxPvs) {
    $pv = $fauxPvs()->firstWhere('id', (int) $id);
    abort_if(! $pv, 403, 'Vous n\'avez pas accès à ce procès-verbal.');

    return view('pvs.show', ['pv' => $pv]);
})->whereNumber('id')->name('pvs.show');
// ===== FIN TEMPORAIRE =====