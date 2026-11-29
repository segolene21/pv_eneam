<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnneeAcademique;
use App\Models\Pv;
use App\Models\Filiere;
use Illuminate\Validation\ValidationException;
class PvDepotController extends Controller
{
    public function create()
{
    abort_unless(auth()->user()->role === 'admin', 403);

    $filieres = Filiere::orderBy('nom')->get();
    // Les années académiques existent déjà dans la base : on ne les invente pas
    $annees = AnneeAcademique::orderByDesc('libelle')->pluck('libelle');

    return view('depot.create', compact('filieres', 'annees'));
}

public function store(Request $request)
{
    abort_unless(auth()->user()->role === 'admin', 403);

    $data = $request->validate([
        'annee' => 'required|exists:annees_academiques,libelle',
        'filiere_code' => 'required|exists:filieres,code',
        'fichier' => [
            'required',
            'file',
            'max:10240',
            'extensions:pdf,jpg,jpeg,png',
            // Vérifie le contenu réel du fichier, pas seulement son nom
            function ($attribute, $fichier, $fail) {
                $autorises = ['application/pdf', 'application/x-pdf', 'image/jpeg', 'image/pjpeg', 'image/png'];
                $detecte = $fichier->getMimeType();
                if (! in_array($detecte, $autorises, true)) {
                    $fail("Le contenu de ce fichier n'est pas un vrai PDF/JPG/PNG (type détecté : {$detecte}). Ouvrez-le et réenregistrez-le en PDF.");
                }
            },
        ],
    ], [
        'fichier.required' => 'Choisissez un fichier.',
        'fichier.file' => 'Le fichier n\'a pas pu être envoyé.',
        'fichier.uploaded' => 'Le fichier n\'a pas pu être envoyé (trop lourd ?).',
        'fichier.max' => 'Le fichier ne doit pas dépasser 10 Mo.',
        'fichier.extensions' => 'Seuls les fichiers PDF, JPG ou PNG sont acceptés.',
        'annee.required' => 'Choisissez une année.',
        'annee.exists' => 'Cette année académique n\'existe pas.',
        'filiere_code.required' => 'Choisissez une filière.',
        'filiere_code.exists' => 'Cette filière n\'existe pas.',
    ]);

    // Les PV supprimés (soft delete) sont exclus : on peut en redéposer un
    if (Pv::where('annee', $data['annee'])->where('filiere_code', $data['filiere_code'])->exists()) {
        throw ValidationException::withMessages([
            'fichier' => 'Un PV existe déjà pour cette filière et cette année.',
        ]);
    }

    $fichier = $request->file('fichier');
    $path = $fichier->store("pvs/{$data['annee']}/{$data['filiere_code']}");

    Pv::create([
        'annee' => $data['annee'],
        'filiere_code' => $data['filiere_code'],
        'fichier_path' => $path,
        'nom_original' => $fichier->getClientOriginalName(),
        'depose_par' => auth()->id(),
    ]);

    if ($request->expectsJson()) {
        return response()->json(['message' => 'PV archivé.']);
    }

    return redirect()->route('depot.create')->with('success', 'PV archivé.');
}
public function destroy(Pv $pv)
{
    abort_unless(auth()->user()->role === 'admin', 403);

    // Soft delete : le PV est masqué partout mais reste en base avec son fichier
    $pv->delete();

    return back()->with('success', 'PV supprimé. Vous pouvez le restaurer depuis « PV supprimés ».');
}

// Liste des PV supprimés (soft delete)
public function corbeille()
{
    abort_unless(auth()->user()->role === 'admin', 403);

    $pvs = Pv::onlyTrashed()->with('filiere')->latest('deleted_at')->get();

    return view('depot.corbeille', compact('pvs'));
}

public function restaurer($id)
{
    abort_unless(auth()->user()->role === 'admin', 403);

    $pv = Pv::onlyTrashed()->findOrFail($id);

    // Un autre PV a pu être déposé entre-temps pour la même filière et la même année
    if (Pv::where('annee', $pv->annee)->where('filiere_code', $pv->filiere_code)->exists()) {
        return back()->with('error', "Impossible de restaurer : un PV {$pv->filiere_code} {$pv->annee} existe déjà. Supprimez-le d'abord.");
    }

    $pv->restore();

    return redirect()->route('depot.corbeille')->with('success', "PV {$pv->filiere_code} {$pv->annee} restauré.");
}
}
