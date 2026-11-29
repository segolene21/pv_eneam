@extends('layouts.inapp')

@section('title', 'Gestion des utilisateurs')
@section('subtitle', 'Comptes ayant accès à l\'archive des PV')

@section('content')

    @if ($compte = session('compte_cree'))
        <div class="card border-success mb-3">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3 text-success">
                    <i class="ti ti-circle-check fs-3"></i>
                    <h3 class="h5 mb-0 text-success">Compte créé pour {{ $compte['name'] }}</h3>
                </div>

                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small text-secondary mb-1">Email de connexion</label>
                        <div class="form-control bg-light">{{ $compte['email'] }}</div>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small text-secondary mb-1">Mot de passe temporaire</label>
                        <div class="input-group">
                            <input id="mdpTemporaire" type="text" readonly
                                   class="form-control bg-light fw-bold fs-5 font-monospace" value="{{ $compte['password'] }}">
                            <button type="button" id="copierMdp" class="btn btn-primary">
                                <i class="ti ti-copy"></i> <span>Copier</span>
                            </button>
                        </div>
                    </div>
                </div>

                <p class="small text-secondary mt-3 mb-0">
                    <i class="ti ti-alert-triangle text-warning"></i>
                    Notez-le maintenant et transmettez-le à l'utilisateur : <strong>il ne sera plus jamais affiché</strong>.
                    L'utilisateur devra le changer à sa première connexion.
                </p>
            </div>
        </div>

        <script>
            document.getElementById('copierMdp').addEventListener('click', function () {
                const champ = document.getElementById('mdpTemporaire');
                champ.select();
                (navigator.clipboard ? navigator.clipboard.writeText(champ.value) : Promise.resolve(document.execCommand('copy')))
                    .then(() => { this.querySelector('span').textContent = 'Copié !'; });
            });
        </script>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-white px-4 py-3">
            <h3 class="h5 mb-0">{{ $users->count() }} utilisateur(s)</h3>
            <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
                <i class="ti ti-plus"></i> Nouveau compte
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Filière</th>
                        <th>Statut MDP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td class="ps-4">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->role === 'admin')
                                    Agent de scolarité
                                @elseif ($user->role === 'chef_departement')
                                    Chef de département
                                @else
                                    Enseignant
                                @endif
                            </td>
                            <td>
                                @if ($user->filiere)
                                    {{ $user->filiere->nom }}
                                @else
                                    <span class="text-secondary">Toutes les filières</span>
                                @endif
                            </td>
                            <td>
                                @if ($user->must_change_password)
                                    <span class="badge bg-warning-subtle text-warning">À changer</span>
                                @else
                                    <span class="badge bg-success-subtle text-success">Actif</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection