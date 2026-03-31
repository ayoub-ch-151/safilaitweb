@extends('layouts.app')

@section('title', 'Modifier la commande')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('commercial.commandes.update', $commande) }}" class="bg-white rounded-xl shadow p-6 space-y-4" id="form-commande">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="client_id" class="block text-sm font-medium text-slate-700 mb-1">Client *</label>
                <select name="client_id" id="client_id" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}" {{ old('client_id', $commande->client_id) == $c->id ? 'selected' : '' }}>{{ $c->nomComplet() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="date_commande" class="block text-sm font-medium text-slate-700 mb-1">Date commande *</label>
                <input type="date" name="date_commande" id="date_commande" value="{{ old('date_commande', $commande->date_commande->format('Y-m-d')) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            </div>
        </div>

        <div>
            <div class="flex justify-between items-center mb-2">
                <label class="block text-sm font-medium text-slate-700">Produits *</label>
                <button type="button" id="add-row" class="text-sm text-blue-600 hover:underline">+ Ajouter une ligne</button>
            </div>
            <div id="produits-container" class="space-y-2">
                @php $produitsOld = old('produits', $commande->produits->map(fn($p) => ['produit_id' => $p->id, 'quantite' => $p->pivot->quantite])->values()->all()); if (empty($produitsOld)) { $produitsOld = [['produit_id' => $produits->first()?->id ?? 0, 'quantite' => 1]]; } @endphp
                @foreach($produitsOld as $i => $item)
                    @php
                        $pid = is_array($item) ? ($item['produit_id'] ?? $item['produit_id']) : $item->id ?? 0;
                        $qty = is_array($item) ? ($item['quantite'] ?? 1) : ($item->pivot->quantite ?? 1);
                    @endphp
                    <div class="produit-row flex gap-2 items-end">
                        <div class="flex-1">
                            <select name="produits[{{ $i }}][produit_id]" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                                @foreach($produits as $p)
                                    <option value="{{ $p->id }}" {{ $pid == $p->id ? 'selected' : '' }}>{{ $p->nom }} ({{ number_format($p->prix_unitaire, 0, ',', ' ') }} DA)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-24">
                            <input type="number" name="produits[{{ $i }}][quantite]" min="1" value="{{ $qty }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                        </div>
                        <button type="button" class="remove-row px-2 py-2 text-red-600 hover:bg-red-50 rounded">×</button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Enregistrer</button>
            <a href="{{ route('commercial.commandes.index') }}" class="px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Annuler</a>
        </div>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('produits-container');
    const addBtn = document.getElementById('add-row');
    let index = container.querySelectorAll('.produit-row').length;
    const produits = @json($produits->map(fn($p) => ['id' => $p->id, 'nom' => $p->nom, 'prix_unitaire' => $p->prix_unitaire]));

    addBtn?.addEventListener('click', function() {
        const row = document.createElement('div');
        row.className = 'produit-row flex gap-2 items-end';
        let options = produits.map(p => `<option value="${p.id}">${p.nom} (${Number(p.prix_unitaire).toLocaleString('fr-FR')} F)</option>`).join('');
        row.innerHTML = `
            <div class="flex-1">
                <select name="produits[${index}][produit_id]" class="w-full px-3 py-2 border border-slate-300 rounded-lg">${options}</select>
            </div>
            <div class="w-24">
                <input type="number" name="produits[${index}][quantite]" min="1" value="1" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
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
