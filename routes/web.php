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
    $pvs = collect();
    $id = 1;

    // PV qui n'ont pas été déposés (pour tester le suivi des manquants)
    $nonDeposes = ['IG-L1-2022-2023', 'IG-L2-2022-2023', 'IG-L3-2022-2023', 'PLAN-L2-2023-2024', 'PLAN-L3-2022-2023'];

    foreach ($fauxFilieres() as $filiere) {
        foreach (['2022-2023', '2023-2024', '2024-2025'] as $i => $annee) {
            foreach (['L1', 'L2', 'L3'] as $k => $niveau) {
                if (in_array("{$filiere->code}-{$niveau}-{$annee}", $nonDeposes)) {
                    continue;
                }

                $pvs->push((object) [
                    'id'              => $id,
                    'filiere'         => $filiere,
                    'annee'           => $annee,
                    'niveau'          => $niveau,
                    'vues'            => 10 + ($id * 17) % 110,
                    'telechargements' => 3 + ($id * 7) % 45,
                    'created_at'      => now()->subDays((2 - $i) * 330 + $k * 5 + 3),
                ]);
                $id++;
            }
        }
    }

    // Règle d'accès : un chef et un enseignant ne voient que leur filière
    // (si l'enseignant doit tout voir, garde seulement ['chef_departement'])
    if (in_array(auth()->user()->role, ['chef_departement', 'enseignant'])) {
        $pvs = $pvs->where('filiere.id', auth()->user()->filiere_id);
    }

    return $pvs->values();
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

    // Années et niveaux attendus pour le suivi des dépôts
    $annees  = collect(['2024-2025', '2023-2024', '2022-2023']);
    $niveaux = collect(['L1', 'L2', 'L3']);

    $filieres = $fauxFilieres()
        ->when($user->role === 'chef_departement',
            fn ($c) => $c->where('id', $user->filiere_id))
        ->values();

    // Un PV est attendu pour chaque filière, chaque niveau et chaque année
    $attendus  = $filieres->count() * $niveaux->count() * $annees->count();
    $manquants = $attendus - $pvs->whereIn('annee', $annees)->count();

    return view('dashboard', [
        'pvs'       => $pvs,
        'filieres'  => $filieres,
        'annees'    => $annees,
        'niveaux'   => $niveaux,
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
Route::middleware('auth')->get('/pvs/create', function () use ($fauxFilieres) {
    $user = auth()->user();
    abort_unless(in_array($user->role, ['admin', 'chef_departement']), 403, 'Seuls l\'admin et le chef de département peuvent ajouter un PV.');

    return view('pvs.create', [
        // Le chef n'a que sa filière
        'filieres' => $fauxFilieres()
            ->when($user->role === 'chef_departement', fn ($c) => $c->where('id', $user->filiere_id))
            ->values(),
        'annees'  => ['2024-2025', '2023-2024', '2022-2023'],
        'niveaux' => ['L1', 'L2', 'L3'],
    ]);
})->name('pvs.create');
Route::middleware('auth')->get('/pvs/{id}', function ($id) use ($fauxPvs) {
    $pv = $fauxPvs()->firstWhere('id', (int) $id);
    abort_if(! $pv, 403, 'Vous n\'avez pas accès à ce procès-verbal.');

    return view('pvs.show', ['pv' => $pv]);
})->whereNumber('id')->name('pvs.show');
// ===== FIN TEMPORAIRE =====