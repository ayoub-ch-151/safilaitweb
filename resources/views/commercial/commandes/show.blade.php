@extends('layouts.app')

@section('title', 'Commande #' . $commande->id)

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold">Commande #{{ $commande->id }}</h2>
    <div class="flex gap-2">
        @if($commande->statut === 'en_attente')
            <a href="{{ route('commercial.commandes.edit', $commande) }}" class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700">Modifier</a>
            <form action="{{ route('commercial.commandes.validate', $commande) }}" method="POST" class="inline">@csrf<button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Valider</button></form>
            <form action="{{ route('commercial.commandes.refuse', $commande) }}" method="POST" class="inline">@csrf<button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Refuser</button></form>
            <form action="{{ route('commercial.commandes.cancel', $commande) }}" method="POST" class="inline" onsubmit="return confirm('Annuler cette commande ?');">@csrf<button type="submit" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50">Annuler la commande</button></form>
        @endif
        @if($commande->statut === 'validee')
            <a href="{{ route('commercial.commandes.bon', $commande) }}" target="_blank" class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700">Bon de commande</a>
            <a href="{{ route('commercial.commandes.facture', $commande) }}" target="_blank" class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700">Facture</a>
            <form action="{{ route('commercial.commandes.cancel', $commande) }}" method="POST" class="inline" onsubmit="return confirm('Annuler cette commande validée ? Une livraison planifiée sera supprimée.');">@csrf<button type="submit" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50">Annuler la commande</button></form>
        @endif
    </div>
</div>
<div class="bg-white rounded-xl shadow p-6 space-y-4">
    <p><span class="text-slate-500">Date :</span> {{ $commande->dateCommandeFormatee() }}</p>
    <p><span class="text-slate-500">Client :</span> {{ $commande->client->nomComplet() }}</p>
    <p><span class="text-slate-500">Statut :</span>
        @if($commande->statut === 'en_attente') <span class="text-amber-600">En attente</span>
        @elseif($commande->statut === 'validee') <span class="text-green-600">Validée</span>
        @elseif($commande->statut === 'refusee') <span class="text-red-600">Refusée</span>
        @elseif($commande->statut === 'annulee') <span class="text-slate-600">Annulée</span>
        @endif
    </p>
    <div>
        <h3 class="font-medium text-slate-700 mb-2">Détail des produits</h3>
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50"><tr><th class="px-4 py-2 text-left text-xs font-medium text-slate-500">Produit</th><th class="px-4 py-2 text-right text-xs font-medium text-slate-500">Qté</th><th class="px-4 py-2 text-right text-xs font-medium text-slate-500">Prix unit.</th><th class="px-4 py-2 text-right text-xs font-medium text-slate-500">Total</th></tr></thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($commande->produits as $p)
                    <tr>
                        <td class="px-4 py-2">{{ $p->nom }}</td>
                        <td class="px-4 py-2 text-right">{{ $p->pivot->quantite }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($p->prix_unitaire, 0, ',', ' ') }} DA</td>
                        <td class="px-4 py-2 text-right">{{ number_format($p->prix_unitaire * $p->pivot->quantite, 0, ',', ' ') }} DA</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="mt-2 text-right font-semibold">Montant total : {{ number_format($commande->montant_total, 0, ',', ' ') }} DA</p>
    </div>
</div>
@endsection
