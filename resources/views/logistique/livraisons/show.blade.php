@extends('layouts.app')

@section('title', 'Livraison #' . $livraison->id)

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold">Livraison #{{ $livraison->id }}</h2>
    <a href="{{ route('logistique.livraisons.bon', $livraison) }}" target="_blank" class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700">Bon de livraison</a>
</div>
<div class="bg-white rounded-xl shadow p-6 space-y-4">
    <p><span class="text-slate-500">Date :</span> {{ $livraison->date_livraison->format('d/m/Y') }}</p>
    <p><span class="text-slate-500">Statut :</span>
        @if(in_array($livraison->statut, ['planifiee', 'planifiée'], true)) Planifiée
        @elseif(in_array($livraison->statut, ['en_cours', 'en cours'], true)) En cours
        @elseif(in_array($livraison->statut, ['non_livree', 'non livree', 'non livrée'], true)) Non livrée
        @elseif(in_array($livraison->statut, ['refusee', 'refusée'], true)) Refusée
        @else
            Livrée
        @endif
    </p>
    <p><span class="text-slate-500">Client :</span> {{ $livraison->commande->client->nomComplet() }}</p>
    <p><span class="text-slate-500">Camion :</span> {{ $livraison->camion?->matricule ?? '—' }}</p>
    <p><span class="text-slate-500">Chauffeur :</span> {{ $livraison->chauffeur?->nomComplet() ?? '—' }}</p>
    <p><span class="text-slate-500">Tournée :</span> {{ $livraison->tournee ? $livraison->tournee->date_tournee->format('d/m/Y') : '—' }}</p>
    @if(!empty($livraison->refus_motif) && in_array($livraison->statut, ['refusee', 'refusée', 'non_livree', 'non livree', 'non livrée'], true))
        <p><span class="text-slate-500">Motif :</span> {{ $livraison->refus_motif }}</p>
    @endif
    <div>
        <h3 class="font-medium text-slate-700 mb-2">Détail commande</h3>
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50"><tr><th class="px-4 py-2 text-left text-xs font-medium text-slate-500">Produit</th><th class="px-4 py-2 text-right text-xs font-medium text-slate-500">Quantité</th></tr></thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($livraison->commande->produits as $p)
                    <tr><td class="px-4 py-2">{{ $p->nom }}</td><td class="px-4 py-2 text-right">{{ $p->pivot->quantite }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
