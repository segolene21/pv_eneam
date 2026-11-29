@extends('layouts.inapp')

@section('title', 'Tableau de bord')

@section('content')

    @php
        $estAdmin     = auth()->user()->role === 'admin';
        $peutDeposer  = in_array(auth()->user()->role, ['admin', 'chef_departement']);

        // Les plus consultés et les plus téléchargés
        $plusLus         = $pvs->sortByDesc('vues')->take(5)->values();
        $plusTelecharges = $pvs->sortByDesc('telechargements')->take(5)->values();
        $maxVues = max(1, $plusLus->max('vues') ?? 0);
        $maxTel  = max(1, $plusTelecharges->max('telechargements') ?? 0);

        // Données des graphiques
        $attendus = $filieres->count() * $niveaux->count() * $annees->count();
        $deposes  = $attendus - $manquants;

        if ($estAdmin) {
            $titre2  = 'PV par filière';
            $labels2 = $filieres->pluck('code')->values();
            $data2   = $filieres->map(fn ($f) => $pvs->where('filiere.id', $f->id)->count())->values();
        } else {
            $titre2  = 'PV par année';
            $labels2 = $annees->values();
            $data2   = $annees->map(fn ($a) => $pvs->where('annee', $a)->count())->values();
        }
    @endphp

    <style>
        .carte-stat { transition: transform .2s ease, box-shadow .2s ease; }
        .carte-stat:hover { transform: translateY(-4px); box-shadow: 0 .75rem 1.5rem rgba(0, 0, 0, .1); }
    </style>

    {{-- Bandeau d'accueil --}}
    <div class="card border-0 mb-3" style="background: linear-gradient(135deg, #302C4D 0%, #657E92 100%);">
        <div class="card-body p-4 p-lg-5 text-white d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
               <p class="mb-1 opacity-75">{{ now()->locale('fr')->translatedFormat('l d F Y') }}</p>
                <h2 class="h3 text-white mb-1">Bonjour, {{ auth()->user()->name }}</h2>
                <p class="mb-0 opacity-75">
                    {{ $estAdmin ? 'Vous gérez l\'archive de toutes les filières.' : 'Vous gérez les PV de votre filière.' }}
                    @if ($estAdmin && $nbMdp)
                        {{ $nbMdp }} compte(s) doivent encore changer leur mot de passe.
                    @endif
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                @if ($peutDeposer && Route::has('pvs.create'))
                    <a href="{{ route('pvs.create') }}" class="btn btn-light">
                        <i class="ti ti-upload"></i> Ajouter un PV
                    </a>
                @endif
                <a href="{{ route('pvs.parcourir') }}" class="btn btn-outline-light">
                    <i class="ti ti-file-text"></i> Consulter les PV
                </a>
                @if ($estAdmin && Route::has('admin.users.create'))
                    <a href="{{ route('admin.users.create') }}" class="btn btn-outline-light">
                        <i class="ti ti-user-plus"></i> Créer un compte
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Alerte PV manquants --}}
    @if ($manquants > 0)
        <div class="alert alert-warning d-flex align-items-center gap-2">
            <i class="ti ti-alert-triangle fs-4"></i>
            <span><strong>{{ $manquants }}</strong> PV manquant(s) dans l'archive. Voir le suivi des dépôts plus bas.</span>
        </div>
    @endif

    {{-- Chiffres --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="card carte-stat p-4 bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-2 h-100">
                <div class="d-flex gap-3">
                    <div class="icon-shape icon-md bg-primary text-white rounded-2"><i class="ti ti-file-text fs-4"></i></div>
                    <div>
                        <h2 class="mb-2 fs-6">PV déposés</h2>
                        <h3 class="fw-bold mb-0">{{ $pvs->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 col-12">
            <div class="card carte-stat p-4 bg-info bg-opacity-10 border border-info border-opacity-25 rounded-2 h-100">
                <div class="d-flex gap-3">
                    <div class="icon-shape icon-md bg-info text-white rounded-2"><i class="ti ti-eye fs-4"></i></div>
                    <div>
                        <h2 class="mb-2 fs-6">Consultations</h2>
                        <h3 class="fw-bold mb-0">{{ $pvs->sum('vues') }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 col-12">
            <div class="card carte-stat p-4 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-2 h-100">
                <div class="d-flex gap-3">
                    <div class="icon-shape icon-md bg-success text-white rounded-2"><i class="ti ti-download fs-4"></i></div>
                    <div>
                        <h2 class="mb-2 fs-6">Téléchargements</h2>
                        <h3 class="fw-bold mb-0">{{ $pvs->sum('telechargements') }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 col-12">
            <div class="card carte-stat p-4 bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-2 h-100">
                <div class="d-flex gap-3">
                    <div class="icon-shape icon-md bg-danger text-white rounded-2"><i class="ti ti-file-off fs-4"></i></div>
                    <div>
                        <h2 class="mb-2 fs-6">PV manquants</h2>
                        <h3 class="fw-bold mb-0">{{ $manquants }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
            {{-- Les 3 derniers PV ajoutés --}}
    @php
        $derniers = $pvs->sortByDesc('created_at')->take(3)->values();
    @endphp

    <div class="card mb-3">
        <div class="card-header bg-white px-4 py-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="ti ti-clock text-primary fs-4"></i>
                <h3 class="h5 mb-0">Derniers PV ajoutés</h3>
            </div>
            <a href="{{ route('pvs.parcourir') }}" class="btn btn-sm btn-outline-secondary">Voir tous</a>
        </div>

        <div class="card-body">
            <div class="row g-3">
                @forelse ($derniers as $pv)
                    <div class="col-lg-4">
                        <a href="{{ route('pvs.show', $pv->id) }}" class="text-decoration-none">
                            <div class="card carte-stat h-100 p-3 border">
                                <div class="d-flex gap-3 align-items-center">
                                    <div class="icon-shape icon-md bg-primary text-white rounded-2">
                                        <i class="ti ti-file-text fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">{{ $pv->filiere->code }} - {{ $pv->annee }}</div>
                                        <small class="text-secondary d-block">{{ $pv->filiere->nom }}</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                    <small class="text-secondary">
                                        <i class="ti ti-calendar"></i>
                                        {{ $pv->created_at->locale('fr')->diffForHumans() }}
                                    </small>
                                    <span class="badge bg-primary-subtle text-primary">{{ $pv->niveau }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center text-secondary py-3">Aucun PV déposé pour le moment.</div>
                @endforelse
            </div>
        </div>
    </div>
    {{-- Les plus consultés / les plus téléchargés --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white px-4 py-3 d-flex align-items-center gap-2">
                    <i class="ti ti-eye text-info fs-4"></i>
                    <h3 class="h5 mb-0">PV les plus consultés</h3>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($plusLus as $i => $pv)
                        <a href="{{ route('pvs.show', $pv->id) }}" class="list-group-item list-group-item-action px-4 py-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div>
                                    <span class="badge bg-primary-subtle text-primary me-2">{{ $i + 1 }}</span>
                                    <span class="fw-semibold">{{ $pv->filiere->code }} - {{ $pv->annee }}</span>
                                    <small class="text-secondary d-block ms-4">{{ $pv->filiere->nom }}</small>
                                </div>
                                <span class="fw-bold">{{ $pv->vues }} <small class="text-secondary fw-normal">vues</small></span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: {{ round($pv->vues / $maxVues * 100) }}%"></div>
                            </div>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-secondary py-4">Aucun PV pour le moment.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white px-4 py-3 d-flex align-items-center gap-2">
                    <i class="ti ti-download text-success fs-4"></i>
                    <h3 class="h5 mb-0">PV les plus téléchargés</h3>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($plusTelecharges as $i => $pv)
                        <a href="{{ route('pvs.show', $pv->id) }}" class="list-group-item list-group-item-action px-4 py-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div>
                                    <span class="badge bg-primary-subtle text-primary me-2">{{ $i + 1 }}</span>
                                    <span class="fw-semibold">{{ $pv->filiere->code }} - {{ $pv->annee }}</span>
                                    <small class="text-secondary d-block ms-4">{{ $pv->filiere->nom }}</small>
                                </div>
                                <span class="fw-bold">{{ $pv->telechargements }} <small class="text-secondary fw-normal">téléch.</small></span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: {{ round($pv->telechargements / $maxTel * 100) }}%"></div>
                            </div>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-secondary py-4">Aucun PV pour le moment.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Graphiques --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white px-4 py-3">
                    <h3 class="h5 mb-0">Dépôts : déposés et manquants</h3>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 280px;"><canvas id="graphDepots"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white px-4 py-3">
                    <h3 class="h5 mb-0">{{ $titre2 }}</h3>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 280px;"><canvas id="graphRepartition"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Suivi des dépôts --}}
        {{-- Suivi des dépôts --}}
    <div class="card mb-3">
        <div class="card-header bg-white px-4 py-3">
            <h3 class="h5 mb-0">Suivi des dépôts</h3>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Filière</th>
                        <th>Niveau</th>
                        @foreach ($annees as $a)
                            <th class="text-center">{{ $a }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($filieres as $f)
                        @foreach ($niveaux as $n)
                            <tr>
                                <td class="ps-4 fw-semibold">{{ $loop->first ? $f->nom : '' }}</td>
                                <td>{{ $n }}</td>
                                @foreach ($annees as $a)
                                    @php
                                        $pv = $pvs->first(fn ($p) => $p->filiere->id === $f->id && $p->niveau === $n && $p->annee === $a);
                                    @endphp
                                    <td class="text-center">
                                        @if ($pv)
                                            <a href="{{ route('pvs.show', $pv->id) }}"
                                               class="badge bg-success-subtle text-success text-decoration-none">
                                                <i class="ti ti-check"></i> Déposé
                                            </a>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">
                                                <i class="ti ti-x"></i> Manquant
                                            </span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="{{ $annees->count() + 2 }}" class="text-center text-secondary py-4">
                                Aucune filière à afficher.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="{{ asset('inapp/vendor/chart.umd.js') }}"></script>
    <script>
        const couleurs = ['#E66239', '#302C4D', '#657E92', '#A3B2BE', '#198754'];
        const options = {
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        };

        new Chart(document.getElementById('graphDepots'), {
            type: 'doughnut',
            data: {
                labels: ['Déposés', 'Manquants'],
                datasets: [{ data: @json([$deposes, $manquants]), backgroundColor: ['#198754', '#dc3545'] }]
            },
            options: options
        });

        new Chart(document.getElementById('graphRepartition'), {
            type: 'doughnut',
            data: {
                labels: @json($labels2),
                datasets: [{ data: @json($data2), backgroundColor: couleurs }]
            },
            options: options
        });
    </script>

@endsection