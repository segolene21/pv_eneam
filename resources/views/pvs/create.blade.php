@extends('layouts.inapp')

@section('title', 'Ajouter un procès-verbal')
@section('subtitle', 'Glissez le fichier du PV dans la zone, puis complétez les informations')

@section('content')

    @php $estAdmin = auth()->user()->role === 'admin'; @endphp

    <style>
        .zone-depot {
            border: 2px dashed #c9cdd3;
            border-radius: .75rem;
            padding: 4rem 1.5rem;
            text-align: center;
            cursor: pointer;
            background: #fafafa;
            transition: border-color .2s ease, background .2s ease, transform .2s ease;
        }
        .zone-depot:hover,
        .zone-depot.survol {
            border-color: #E66239;
            background: rgba(230, 98, 57, .06);
        }
        .zone-depot.survol { transform: scale(1.01); }
    </style>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form id="formDepot" method="POST"
          action="{{ Route::has('pvs.store') ? route('pvs.store') : '#' }}"
          enctype="multipart/form-data">
        @csrf

        <div class="row g-3">

            {{-- Zone de dépôt --}}
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header bg-white px-4 py-3">
                        <h3 class="h5 mb-0">Document</h3>
                    </div>
                    <div class="card-body">

                        <div id="zoneDepot" class="zone-depot">
                            <i class="ti ti-cloud-upload text-primary" style="font-size: 3.5rem;"></i>
                            <h4 class="h5 mt-2 mb-1">Glissez le PV ici</h4>
                            <p class="text-secondary mb-2">ou cliquez pour choisir un fichier</p>
                            <small class="text-secondary">PDF, JPG ou PNG - 10 Mo maximum</small>
                        </div>

                        <input id="champFichier" name="fichier" type="file"
                               accept=".pdf,.jpg,.jpeg,.png" class="d-none">

                        {{-- Fichier choisi --}}
                        <div id="apercuFichier"
                             class="d-none border rounded p-3 d-flex align-items-center gap-3">
                            <div class="icon-shape icon-md bg-primary text-white rounded-2">
                                <i class="ti ti-file-text fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div id="nomFichier" class="fw-semibold"></div>
                                <small id="tailleFichier" class="text-secondary"></small>
                            </div>
                            <button type="button" id="retirerFichier" class="btn btn-sm btn-outline-danger">
                                <i class="ti ti-trash"></i> Retirer
                            </button>
                        </div>

                        <div id="erreurFichier" class="text-danger small mt-2"></div>
                        @error('fichier')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Informations --}}
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header bg-white px-4 py-3">
                        <h3 class="h5 mb-0">Informations</h3>
                    </div>
                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label">Filière</label>
                            @if ($estAdmin)
                                <select name="filiere_id" class="form-select @error('filiere_id') is-invalid @enderror" required>
                                    <option value="">-- Choisir --</option>
                                    @foreach ($filieres as $f)
                                        <option value="{{ $f->id }}" @selected(old('filiere_id') == $f->id)>
                                            {{ $f->code }} - {{ $f->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                {{-- Le chef dépose seulement pour sa filière --}}
                                <input type="text" class="form-control" value="{{ $filieres->first()->nom ?? '' }}" disabled>
                                <input type="hidden" name="filiere_id" value="{{ $filieres->first()->id ?? '' }}">
                            @endif
                            @error('filiere_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Année</label>
                            <select name="annee" class="form-select @error('annee') is-invalid @enderror" required>
                                <option value="">-- Choisir --</option>
                                @foreach ($annees as $a)
                                    <option value="{{ $a }}" @selected(old('annee') === $a)>{{ $a }}</option>
                                @endforeach
                            </select>
                            @error('annee')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Niveau</label>
                            <select name="niveau" class="form-select @error('niveau') is-invalid @enderror" required>
                                <option value="">-- Choisir --</option>
                                @foreach ($niveaux as $n)
                                    <option value="{{ $n }}" @selected(old('niveau') === $n)>{{ $n }}</option>
                                @endforeach
                            </select>
                            @error('niveau')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <p class="text-secondary small mb-4">
                            <i class="ti ti-info-circle"></i>
                           Un seul PV par filière, par niveau et par année.
                        </p>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('pvs.parcourir') }}" class="btn btn-outline-secondary">Annuler</a>
                            <button type="submit" id="boutonEnvoyer" class="btn btn-primary" disabled>
                                <i class="ti ti-upload"></i> Enregistrer le PV
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>

    <script>
        const enregistrementPret = @json(Route::has('pvs.store'));
        const formatsAcceptes = ['application/pdf', 'image/jpeg', 'image/png'];
        const tailleMax = 10 * 1024 * 1024;

        const zone = document.getElementById('zoneDepot');
        const champ = document.getElementById('champFichier');
        const apercu = document.getElementById('apercuFichier');
        const nomFichier = document.getElementById('nomFichier');
        const tailleFichier = document.getElementById('tailleFichier');
        const erreur = document.getElementById('erreurFichier');
        const bouton = document.getElementById('boutonEnvoyer');

        function choisir(fichier) {
            erreur.textContent = '';
            if (!fichier) return;

            if (!formatsAcceptes.includes(fichier.type)) {
                champ.value = '';
                erreur.textContent = 'Format refusé : PDF, JPG ou PNG uniquement.';
                return;
            }
            if (fichier.size > tailleMax) {
                champ.value = '';
                erreur.textContent = 'Fichier trop lourd : 10 Mo maximum.';
                return;
            }

            // Met le fichier déposé dans le champ du formulaire
            const transfert = new DataTransfer();
            transfert.items.add(fichier);
            champ.files = transfert.files;

            nomFichier.textContent = fichier.name;
            tailleFichier.textContent = (fichier.size / 1024 / 1024).toFixed(2) + ' Mo';
            zone.classList.add('d-none');
            apercu.classList.remove('d-none');
            bouton.disabled = false;
        }

        function retirer() {
            champ.value = '';
            apercu.classList.add('d-none');
            zone.classList.remove('d-none');
            bouton.disabled = true;
            erreur.textContent = '';
        }

        zone.addEventListener('click', () => champ.click());
        champ.addEventListener('change', () => choisir(champ.files[0]));

        ['dragenter', 'dragover'].forEach(nom => zone.addEventListener(nom, ev => {
            ev.preventDefault();
            zone.classList.add('survol');
        }));
        ['dragleave', 'drop'].forEach(nom => zone.addEventListener(nom, ev => {
            ev.preventDefault();
            zone.classList.remove('survol');
        }));
        zone.addEventListener('drop', ev => choisir(ev.dataTransfer.files[0]));

        document.getElementById('retirerFichier').addEventListener('click', retirer);

        document.getElementById('formDepot').addEventListener('submit', ev => {
            if (!enregistrementPret) {
                ev.preventDefault();
                alert('Test de l\'interface : l\'enregistrement sera branché avec le contrôleur de dépôt.');
            }
        });
    </script>

@endsection