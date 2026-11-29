@extends('layouts.inapp')

@section('title', 'PV supprimés')
@section('subtitle', 'Ces PV sont masqués dans l\'application mais conservés avec leur fichier')

@section('content')

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2">
            <i class="ti ti-circle-check fs-4"></i> <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger d-flex align-items-center gap-2">
            <i class="ti ti-alert-triangle fs-4"></i> <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-header bg-white px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="ti ti-trash text-danger fs-4"></i>
                <h3 class="h5 mb-0">{{ $pvs->count() }} PV supprimé(s)</h3>
            </div>
            <a href="{{ route('archive.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="ti ti-arrow-left"></i> Retour à l'archive
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Année</th>
                        <th>Filière</th>
                        <th>Fichier</th>
                        <th>Supprimé le</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pvs as $pv)
                        <tr>
                            <td class="ps-4"><span class="badge bg-secondary-subtle text-secondary">{{ $pv->annee }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $pv->filiere_code }}</div>
                                <small class="text-secondary">{{ $pv->filiere->nom ?? '' }}</small>
                            </td>
                            <td class="text-truncate" style="max-width: 260px;" title="{{ $pv->nom_original }}">
                                <i class="ti ti-paperclip text-secondary"></i> {{ $pv->nom_original }}
                            </td>
                            <td class="text-secondary">{{ $pv->deleted_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end pe-4">
                                <form method="POST" action="{{ route('depot.restaurer', $pv->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-success">
                                        <i class="ti ti-restore"></i> Restaurer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-5">
                                <i class="ti ti-trash-off fs-1 d-block mb-2"></i>
                                Aucun PV supprimé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
