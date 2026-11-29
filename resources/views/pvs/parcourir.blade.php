@extends('layouts.inapp')

@section('title', 'Procès-verbaux')
@section('subtitle', 'Consultez les PV de délibération')

@section('content')

    {{-- Filtres --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('pvs.parcourir') }}" class="row g-3 align-items-end">
                @if (auth()->user()->role !== 'chef_departement')
                    <div class="col-md-3">
                        <label class="form-label">Filière</label>
                        <select name="filiere" class="form-select">
                            <option value="">Toutes</option>
                            @foreach ($filieres as $f)
                                <option value="{{ $f->id }}" @selected(request('filiere') == $f->id)>{{ $f->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-md-3">
                    <label class="form-label">Année</label>
                    <select name="annee" class="form-select">
                        <option value="">Toutes</option>
                        @foreach ($annees as $a)
                            <option value="{{ $a }}" @selected(request('annee') === $a)>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Niveau</label>
                    <select name="niveau" class="form-select">
                        <option value="">Tous</option>
                        @foreach ($niveaux as $n)
                            <option value="{{ $n }}" @selected(request('niveau') === $n)>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-filter"></i> Filtrer
                    </button>
                    @if (request()->hasAny(['filiere', 'annee', 'niveau']))
    <a href="{{ route('pvs.parcourir') }}" class="btn btn-outline-secondary">Réinitialiser</a>
@endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-white px-4 py-3">
            <h3 class="h5 mb-0">{{ $pvs->count() }} procès-verbal(aux)</h3>

            @if (auth()->user()->role === 'admin' && Route::has('pvs.create'))
                <a href="{{ route('pvs.create') }}" class="btn btn-sm btn-primary">
                    <i class="ti ti-plus"></i> Ajouter un PV
                </a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Filière</th>
                        <th>Année</th>
                        <th>Niveau</th>
                        <th>Déposé le</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pvs as $pv)
                        <tr>
                            <td class="ps-4">{{ $pv->filiere->nom }}</td>
                            <td>{{ $pv->annee }}</td>
                            <td>{{ $pv->niveau }}</td>
                            <td>{{ $pv->created_at->format('d/m/Y') }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('pvs.show', $pv->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="ti ti-eye"></i> Voir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-5">
                                Aucun PV ne correspond à votre recherche.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection