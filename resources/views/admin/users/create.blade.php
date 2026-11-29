@extends('layouts.inapp')

@section('title', 'Créer un compte utilisateur')
@section('subtitle', 'Un mot de passe temporaire sera généré')

@section('content')

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.users.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nom complet</label>
                            <input id="name" name="name" type="text" required
                                   value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse email</label>
                            <input id="email" name="email" type="email" required
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Rôle</label>
                            <select id="role" name="role"
                                    class="form-select @error('role') is-invalid @enderror">
                                <option value="chef_departement" @selected(old('role') === 'chef_departement')>Chef de département</option>
                                <option value="enseignant" @selected(old('role') === 'enseignant')>Enseignant (lecture seule)</option>
                                <option value="admin" @selected(old('role') === 'admin')>Agent de scolarité (Administrateur)</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Filière : seulement pour un chef de département --}}
                        <div class="mb-3" id="blocFiliere">
                            <label for="filiere_code" class="form-label">Filière</label>
                            <select id="filiere_code" name="filiere_code"
                                    class="form-select @error('filiere_code') is-invalid @enderror">
                                <option value="" disabled @selected(! old('filiere_code'))>-- Choisir une filière --</option>
                                @foreach ($filieres as $filiere)
                                    <option value="{{ $filiere->code }}" @selected(old('filiere_code') === $filiere->code)>
                                        {{ ($filiere->code ? $filiere->code . ' - ' : '') . ($filiere->nom ?? 'Filière #' . $filiere->id) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('filiere_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Annuler</a>
                            <button type="submit" class="btn btn-primary">Créer le compte</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const role = document.getElementById('role');
        const blocFiliere = document.getElementById('blocFiliere');
        const filiere = document.getElementById('filiere_code');

        function majFiliere() {
            const estChef = role.value === 'chef_departement';
            blocFiliere.hidden = !estChef;
            filiere.required = estChef;
            filiere.disabled = !estChef; // non envoyée pour les autres rôles
        }

        role.addEventListener('change', majFiliere);
        majFiliere();
    </script>

@endsection