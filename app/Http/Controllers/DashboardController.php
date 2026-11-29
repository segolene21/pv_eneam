<?php

namespace App\Http\Controllers;

use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Pv;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user    = auth()->user();
        $estChef = $user->role === 'chef_departement';

        // L'enseignant lit les PV : il n'a pas de tableau de bord
        if ($user->role === 'enseignant') {
            return redirect()->route('archive.index');
        }

        // Règle d'accès : un chef de département ne voit que sa filière
        $pvs = Pv::with('filiere')
            ->when($estChef, fn ($q) => $q->where('filiere_code', $user->filiere_code))
            ->get();

        $filieres = Filiere::query()
            ->when($estChef, fn ($q) => $q->where('code', $user->filiere_code))
            ->orderBy('nom')
            ->get();

        // Années suivies : celles déclarées + celles qui ont déjà un PV
        $annees = AnneeAcademique::pluck('libelle')
            ->merge(Pv::distinct()->pluck('annee'))
            ->unique()
            ->sort()
            ->values();

        // Un PV attendu par filière et par année
        $attendus  = $filieres->count() * $annees->count();
        $deposes   = $pvs->whereIn('annee', $annees)->whereIn('filiere_code', $filieres->pluck('code'))->count();
        $manquants = max(0, $attendus - $deposes);

        $nbMdp = $user->role === 'admin'
            ? User::where('must_change_password', true)->count()
            : 0;

        return view('dashboard', compact('pvs', 'filieres', 'annees', 'manquants', 'nbMdp'));
    }
}
