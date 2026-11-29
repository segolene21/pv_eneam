@extends('layouts.inapp')

@section('title', 'Ajouter des PV')
@section('subtitle', 'Glissez un ou plusieurs PV, vérifiez l\'année et la filière, puis archivez')

@section('content')

<style>
    #zone {
        border: 2px dashed #c9cdd3;
        border-radius: .75rem;
        padding: 3.5rem 1.5rem;
        text-align: center;
        cursor: pointer;
        background: #fafafa;
        transition: border-color .2s ease, background .2s ease;
    }
    #zone:hover { border-color: #E66239; background: rgba(230, 98, 57, .06) !important; }
</style>

<div class="card mb-3">
    <div class="card-header bg-white px-4 py-3 d-flex align-items-center gap-2">
        <i class="ti ti-cloud-upload text-primary fs-4"></i>
        <h3 class="h5 mb-0">Fichiers</h3>
    </div>
    <div class="card-body">
        <div id="zone">
            <i class="ti ti-cloud-upload text-primary" style="font-size: 3.5rem;"></i>
            <h4 class="h5 mt-2 mb-1">Glissez vos PV ici</h4>
            <p class="text-secondary mb-2">ou cliquez pour les choisir</p>
            <small class="text-secondary">PDF, JPG ou PNG - 10 Mo maximum par fichier</small>
            <input type="file" id="choix" multiple accept=".pdf,.jpg,.jpeg,.png" hidden>
        </div>
        <p class="text-secondary small mt-3 mb-0">
            <i class="ti ti-info-circle"></i>
            Un seul PV par filière et par année. L'année et la filière sont détectées dans le nom du fichier quand c'est possible (ex. <code>PV_IG_2024-2025.pdf</code>).
        </p>
    </div>
</div>

<div class="card mb-3" id="liste" hidden>
    <div class="card-header bg-white px-4 py-3 d-flex align-items-center gap-2">
        <i class="ti ti-list-check text-primary fs-4"></i>
        <h3 class="h5 mb-0">PV à archiver</h3>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th class="ps-4">Fichier</th><th>Année</th><th>Filière</th><th>Statut</th><th></th></tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
    <div class="card-footer bg-white px-4 py-3 d-flex justify-content-end">
        <button id="archiver" class="btn btn-primary" hidden>
            <i class="ti ti-archive"></i> Archiver tout
        </button>
    </div>
</div>

<script>
const filieres = @json($filieres->pluck('nom', 'code'));
const annees = @json($annees);
const url = "{{ route('depot.store') }}";
const token = "{{ csrf_token() }}";
const listePvs = "{{ route('archive.index') }}";

const zone = document.getElementById('zone');
const choix = document.getElementById('choix');
const liste = document.getElementById('liste');
const corps = liste.querySelector('tbody');
const bouton = document.getElementById('archiver');
const lignes = [];

zone.addEventListener('click', () => choix.click());
zone.addEventListener('dragover', e => { e.preventDefault(); zone.style.background = '#f5f5f5'; });
zone.addEventListener('dragleave', () => { zone.style.background = ''; });
zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.style.background = '';
    ajouter(e.dataTransfer.files);
});
choix.addEventListener('change', () => { ajouter(choix.files); choix.value = ''; });

function detecter(nom) {
    const m = nom.match(/(\d{4})\s*[-_\/]\s*(\d{4})/);
    const annee = m ? m[1] + '-' + m[2] : '';
    const mots = nom.toUpperCase().split(/[^A-Z0-9]+/);
    const code = Object.keys(filieres).find(c => mots.includes(c.toUpperCase())) || '';
    return { annee, code };
}

function ajouter(fichiers) {
    [...fichiers].forEach(f => {
        const d = detecter(f.name);
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="nom ps-4 fw-semibold text-break"></td>
            <td><select class="form-select form-select-sm annee">
                <option value="">—</option>
                ${annees.map(a => `<option ${a === d.annee ? 'selected' : ''}>${a}</option>`).join('')}
            </select></td>
            <td><select class="form-select form-select-sm filiere">
                <option value="">—</option>
                ${Object.entries(filieres).map(([c, n]) => `<option value="${c}" ${c === d.code ? 'selected' : ''}>${n}</option>`).join('')}
            </select></td>
            <td class="statut small">${d.annee && d.code ? 'Prêt' : 'À compléter'}</td>
            <td><button type="button" class="btn btn-sm btn-outline-secondary retirer">✕</button></td>`;
        tr.querySelector('.nom').textContent = f.name;
        corps.appendChild(tr);
        lignes.push({ f, tr, fait: false });

        tr.querySelector('.retirer').addEventListener('click', () => {
            lignes.splice(lignes.findIndex(l => l.tr === tr), 1);
            tr.remove();
            if (!lignes.length) { liste.hidden = true; bouton.hidden = true; }
        });
    });
    liste.hidden = false;
    bouton.hidden = false;
}

bouton.addEventListener('click', async () => {
    bouton.disabled = true;
    for (const l of lignes) {
        if (l.fait) continue;
        const annee = l.tr.querySelector('.annee').value;
        const code = l.tr.querySelector('.filiere').value;
        const statut = l.tr.querySelector('.statut');
        if (!annee || !code) { statut.textContent = 'À compléter'; continue; }

        statut.textContent = 'Envoi…';
        const fd = new FormData();
        fd.append('_token', token);
        fd.append('annee', annee);
        fd.append('filiere_code', code);
        fd.append('fichier', l.f);

        const r = await fetch(url, { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } });
        if (r.ok) {
            statut.textContent = 'Archivé ✔';
            l.fait = true;
            l.tr.querySelector('.retirer').hidden = true;
        } else {
            const e = await r.json().catch(() => ({}));
            statut.textContent = (e.errors && Object.values(e.errors)[0][0]) || e.message || 'Erreur';
        }
    }
    bouton.disabled = false;

    // Tout est archivé : on va à la liste des PV
    if (lignes.length && lignes.every(l => l.fait)) {
        window.location.href = listePvs;
    }
});
</script>
@endsection