@extends('layouts.inapp')

@section('title', 'Procès-verbaux')
@section('subtitle', 'Archive des PV de délibération par filière et par année')

@section('content')

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2">
            <i class="ti ti-circle-check fs-4"></i> <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Filtres --}}
    <div class="card mb-3">
        <div class="card-body px-4 py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4 col-sm-6">
                    <label class="form-label small text-secondary mb-1">Année</label>
                    <select name="annee" class="form-select">
                        <option value="">Toutes les années</option>
                        @foreach ($annees as $a)
                            <option value="{{ $a }}" @selected(request('annee') === $a)>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label small text-secondary mb-1">Filière</label>
                    <select name="filiere" class="form-select">
                        <option value="">Toutes les filières</option>
                        @foreach ($filieres as $f)
                            <option value="{{ $f->code }}" @selected(request('filiere') === $f->code)>{{ $f->code }} - {{ $f->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button class="btn btn-primary"><i class="ti ti-filter"></i> Filtrer</button>
                    <a href="{{ route('archive.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Liste --}}
    <div class="card mb-3">
        <div class="card-header bg-white px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="ti ti-file-text text-primary fs-4"></i>
                <h3 class="h5 mb-0">{{ $pvs->count() }} PV</h3>
            </div>
            @if (auth()->user()->role === 'admin')
                <div class="d-flex gap-2">
                    <a href="{{ route('depot.corbeille') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="ti ti-trash"></i> PV supprimés
                    </a>
                    <a href="{{ route('depot.create') }}" class="btn btn-sm btn-primary">
                        <i class="ti ti-upload"></i> Ajouter un PV
                    </a>
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Année</th>
                        <th>Filière</th>
                        <th>Fichier</th>
                        <th>Déposé le</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pvs as $pv)
                        <tr>
                            <td class="ps-4"><span class="badge bg-primary-subtle text-primary">{{ $pv->annee }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $pv->filiere_code }}</div>
                                <small class="text-secondary">{{ $pv->filiere->nom ?? '' }}</small>
                            </td>
                            <td class="text-truncate" style="max-width: 260px;" title="{{ $pv->nom_original }}">
                                <i class="ti ti-paperclip text-secondary"></i> {{ $pv->nom_original }}
                            </td>
                            <td class="text-secondary">{{ $pv->created_at->format('d/m/Y') }}</td>
                            <td class="pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('archive.show', $pv->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="ti ti-eye"></i> Voir
                                    </a>
                                    <a href="{{ route('pv.telecharger', $pv) }}" class="btn btn-sm btn-outline-success" title="Télécharger">
                                        <i class="ti ti-download"></i>
                                    </a>
                                    @if (auth()->user()->role === 'admin')
                                        <form method="POST" action="{{ route('depot.destroy', $pv) }}"
                                              onsubmit="return confirm('Supprimer ce PV ? Il pourra être restauré depuis « PV supprimés ».')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-5">
                                <i class="ti ti-file-off fs-1 d-block mb-2"></i>
                                Aucun PV ne correspond à votre recherche.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
