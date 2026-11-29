@extends('layouts.inapp')

@section('title', 'PV ' . $pv->filiere_code . ' - ' . $pv->annee)
@section('subtitle', $pv->filiere->nom ?? $pv->filiere_code)

@section('content')

    <div class="row g-3 mb-3">
        {{-- Informations --}}
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-white px-4 py-3 d-flex align-items-center gap-2">
                    <i class="ti ti-info-circle text-primary fs-4"></i>
                    <h3 class="h5 mb-0">Informations</h3>
                </div>
                <div class="card-body px-4">
                    <dl class="mb-0">
                        <dt class="small text-secondary fw-normal">Filière</dt>
                        <dd class="fw-semibold">{{ $pv->filiere_code }} - {{ $pv->filiere->nom ?? '' }}</dd>

                        <dt class="small text-secondary fw-normal">Année académique</dt>
                        <dd class="fw-semibold">{{ $pv->annee }}</dd>

                        <dt class="small text-secondary fw-normal">Fichier</dt>
                        <dd class="fw-semibold text-break">{{ $pv->nom_original }}</dd>

                        <dt class="small text-secondary fw-normal">Déposé le</dt>
                        <dd class="fw-semibold">
                            {{ $pv->created_at->format('d/m/Y') }}
                            @if ($pv->user) <span class="fw-normal text-secondary">par {{ $pv->user->name }}</span> @endif
                        </dd>

                        <dt class="small text-secondary fw-normal">Statistiques</dt>
                        <dd class="mb-0 d-flex gap-3">
                            <span><i class="ti ti-eye text-info"></i> {{ $pv->nb_consultations }} vues</span>
                            <span><i class="ti ti-download text-success"></i> {{ $pv->nb_telechargements }} téléch.</span>
                        </dd>
                    </dl>
                </div>
                <div class="card-footer bg-white px-4 py-3 d-flex flex-wrap gap-2">
                    <a href="{{ route('pv.telecharger', $pv) }}" class="btn btn-primary">
                        <i class="ti ti-download"></i> Télécharger
                    </a>
                    <a href="{{ route('archive.index') }}" class="btn btn-outline-secondary">
                        <i class="ti ti-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
        </div>

        {{-- Aperçu --}}
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header bg-white px-4 py-3 d-flex align-items-center gap-2">
                    <i class="ti ti-file-text text-primary fs-4"></i>
                    <h3 class="h5 mb-0">Aperçu</h3>
                </div>
                <div class="card-body p-0">
                    <iframe src="{{ route('pv.apercu', $pv) }}" title="Aperçu du PV"
                            class="w-100 d-block rounded-bottom" style="height: 75vh; border: 0;"></iframe>
                </div>
            </div>
        </div>
    </div>

@endsection
