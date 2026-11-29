@extends('layouts.inapp')

@section('title', 'Mon profil')
@section('subtitle', 'Vos informations et votre mot de passe')

@section('content')

    @php $user = auth()->user(); @endphp

    {{-- Message du changement de mot de passe obligatoire --}}
    @if ($user->must_change_password)
        <div class="alert alert-warning d-flex align-items-center gap-2">
            <i class="ti ti-lock fs-4"></i>
            <span>Pour votre sécurité, remplacez votre mot de passe temporaire avant de continuer.</span>
        </div>
    @endif

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success d-flex align-items-center gap-2">
            <i class="ti ti-circle-check fs-4"></i> <span>Vos informations ont été enregistrées.</span>
        </div>
    @elseif (session('status') === 'password-updated')
        <div class="alert alert-success d-flex align-items-center gap-2">
            <i class="ti ti-circle-check fs-4"></i> <span>Votre mot de passe a été modifié.</span>
        </div>
    @endif

    <div class="row g-3 mb-3">

        {{-- Informations --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white px-4 py-3 d-flex align-items-center gap-2">
                    <i class="ti ti-user text-primary fs-4"></i>
                    <h3 class="h5 mb-0">Mes informations</h3>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nom complet</label>
                            <input id="name" name="name" type="text" required autocomplete="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse email</label>
                            <input id="email" name="email" type="email" required autocomplete="username"
                                   value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Rôle</label>
                            <input type="text" class="form-control" disabled
                                   value="{{ match ($user->role) {
                                       'admin' => 'Agent de scolarité',
                                       'chef_departement' => 'Chef de département',
                                       default => 'Enseignant',
                                   } }}{{ $user->filiere ? ' - ' . $user->filiere->nom : '' }}">
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Mot de passe --}}
        <div class="col-lg-6">
            <div class="card h-100 {{ $user->must_change_password ? 'border-warning' : '' }}">
                <div class="card-header bg-white px-4 py-3 d-flex align-items-center gap-2">
                    <i class="ti ti-lock text-primary fs-4"></i>
                    <h3 class="h5 mb-0">Mot de passe</h3>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Mot de passe actuel</label>
                            <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                                   class="form-control @if ($errors->updatePassword->has('current_password')) is-invalid @endif">
                            @foreach ($errors->updatePassword->get('current_password') as $message)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @endforeach
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Nouveau mot de passe</label>
                            <input id="password" name="password" type="password" autocomplete="new-password"
                                   class="form-control @if ($errors->updatePassword->has('password')) is-invalid @endif">
                            @foreach ($errors->updatePassword->get('password') as $message)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @endforeach
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                                   class="form-control @if ($errors->updatePassword->has('password_confirmation')) is-invalid @endif">
                            @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-key"></i> Modifier le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection
