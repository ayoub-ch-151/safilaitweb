@extends('layouts.app')

@section('title', 'Nouvelle commande')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('commercial.commandes.store') }}" class="bg-white rounded-xl shadow p-6 space-y-4" id="form-commande">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="relative">
                <label for="client-combobox-input" class="block text-sm font-medium text-slate-700 mb-1">Client *</label>
                <input type="hidden" name="client_id" id="client_id" value="{{ old('client_id') }}">
                <input type="text" id="client-combobox-input" autocomplete="off" placeholder="Rechercher ou choisir un client…" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm" aria-autocomplete="list" aria-controls="client-combobox-list" aria-expanded="false" role="combobox">
                <ul id="client-combobox-list" role="listbox" class="absolute left-0 right-0 z-20 mt-1 max-h-52 overflow-auto rounded-lg border border-slate-200 bg-white shadow-lg hidden" hidden></ul>
                @error('client_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="date_commande" class="block text-sm font-medium text-slate-700 mb-1">Date commande *</label>
                <input type="date" name="date_commande" id="date_commande" value="{{ old('date_commande', date('Y-m-d')) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @error('date_commande')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <div class="flex justify-between items-center mb-2">
                <label class="block text-sm font-medium text-slate-700">Produits *</label>
                <button type="button" id="add-row" class="text-sm text-blue-600 hover:underline">+ Ajouter une ligne</button>
            </div>
            <div id="produits-container" class="space-y-2">
                <div class="produit-row flex gap-2 items-end">
                    <div class="flex-1">
                        <select name="produits[0][produit_id]" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                            @foreach($produits as $p)
                                <option value="{{ $p->id }}" data-prix="{{ $p->prix_unitaire }}">{{ $p->nom }} ({{ number_format($p->prix_unitaire, 0, ',', ' ') }} DA)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-24">
                        <input type="number" name="produits[0][quantite]" min="1" value="1" class="w-full px-3 py-2 border border-slate-300 rounded-lg" placeholder="Qté">
                    </div>
                    <button type="button" class="remove-row px-2 py-2 text-red-600 hover:bg-red-50 rounded">×</button>
                </div>
            </div>
            @if($produits->isEmpty())
                <p class="text-amber-600 text-sm mt-2">Aucun produit disponible. Ajoutez des produits en base (table produits).</p>
            @endif
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Créer la commande</button>
            <a href="{{ route('commercial.commandes.index') }}" class="px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Annuler</a>
        </div>
    </form>
</div>
@php
    $produitsJsonPayload = base64_encode(json_encode(
        $produits->map(fn ($p) => ['id' => $p->id, 'nom' => $p->nom, 'prix_unitaire' => (float) $p->prix_unitaire])->values()->all(),
        JSON_THROW_ON_ERROR
    ));
    $clientsJsonPayload = base64_encode(json_encode(
        $clients->map(fn ($c) => ['id' => (int) $c->id, 'label' => $c->nomComplet()])->values()->all(),
        JSON_THROW_ON_ERROR
    ));
@endphp
<script>
document.addEventListener('DOMContentLoaded', function() {
    const clientHidden = document.getElementById('client_id');
    const clientInput = document.getElementById('client-combobox-input');
    const clientList = document.getElementById('client-combobox-list');
    if (clientHidden && clientInput && clientList) {
        const clients = JSON.parse(atob('{{ $clientsJsonPayload }}'));
        function esc(s) {
            return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }
        function normalize(s) {
            return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        }
        let selectedId = clientHidden.value ? String(clientHidden.value) : '';
        let selectedLabel = '';
        if (selectedId) {
            const c = clients.find(function (x) { return String(x.id) === selectedId; });
            if (c) {
                selectedLabel = c.label;
                clientInput.value = c.label;
            } else {
                selectedId = '';
                clientHidden.value = '';
            }
        }
        const MIN_CLIENT_QUERY = 2;
        function filtered() {
            const raw = clientInput.value.trim();
            const q = normalize(raw);
            if (raw.length < MIN_CLIENT_QUERY) {
                return [];
            }
            return clients.filter(function (c) {
                return normalize(c.label).includes(q);
            });
        }
        function showList(open) {
            clientList.hidden = !open;
            clientList.classList.toggle('hidden', !open);
            clientInput.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        function renderList() {
            const rows = filtered();
            clientList.innerHTML = rows.length
                ? rows.map(function (c) {
                    return '<li role="option" tabindex="-1" data-id="' + esc(c.id) + '" class="cursor-pointer px-3 py-2 text-sm hover:bg-slate-100">' + esc(c.label) + '</li>';
                }).join('')
                : '<li class="px-3 py-2 text-sm text-slate-500">' + (!clients.length ? 'Aucun client disponible.' : 'Aucun client correspondant.') + '</li>';
        }
        function updateDropdown() {
            if (clientInput.value.trim().length < MIN_CLIENT_QUERY) {
                clientList.innerHTML = '';
                showList(false);
                return;
            }
            renderList();
            showList(true);
        }
        clientInput.addEventListener('focus', updateDropdown);
        clientInput.addEventListener('input', function () {
            if (clientInput.value !== selectedLabel) {
                selectedId = '';
                selectedLabel = '';
                clientHidden.value = '';
            }
            updateDropdown();
        });
        clientList.addEventListener('mousedown', function (e) {
            const li = e.target.closest('li[role="option"][data-id]');
            if (!li) return;
            e.preventDefault();
            const id = li.getAttribute('data-id');
            const c = clients.find(function (x) { return String(x.id) === id; });
            if (!c) return;
            selectedId = id;
            selectedLabel = c.label;
            clientHidden.value = id;
            clientInput.value = c.label;
            showList(false);
        });
        document.addEventListener('click', function (e) {
            if (!clientInput.contains(e.target) && !clientList.contains(e.target)) {
                showList(false);
            }
        });
        document.getElementById('form-commande')?.addEventListener('submit', function (e) {
            if (!clientHidden.value) {
                e.preventDefault();
                clientInput.focus();
                updateDropdown();
            }
        });
    }

    const container = document.getElementById('produits-container');
    const addBtn = document.getElementById('add-row');
    let index = 1;
    const produits = JSON.parse(atob('{{ $produitsJsonPayload }}'));

    addBtn?.addEventListener('click', function() {
        const row = document.createElement('div');
        row.className = 'produit-row flex gap-2 items-end';
        let options = produits.map(p => `<option value="${p.id}" data-prix="${p.prix_unitaire}">${p.nom} (${Number(p.prix_unitaire).toLocaleString('fr-FR')} DA)</option>`).join('');
        row.innerHTML = `
            <div class="flex-1">
                <select name="produits[${index}][produit_id]" class="w-full px-3 py-2 border border-slate-300 rounded-lg">${options}</select>
            </div>
            <div class="w-24">
                <input type="number" name="produits[${index}][quantite]" min="1" value="1" class="w-full px-3 py-2 border border-slate-300 rounded-lg" placeholder="Qté">
            </div>
            <button type="button" class="remove-row px-2 py-2 text-red-600 hover:bg-red-50 rounded">×</button>
        `;
        container.appendChild(row);
        index++;
    });

    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            const rows = container.querySelectorAll('.produit-row');
            if (rows.length > 1) e.target.closest('.produit-row').remove();
        }
    });
});
</script>
@endsection
