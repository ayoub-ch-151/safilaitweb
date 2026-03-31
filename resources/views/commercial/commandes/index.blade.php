@extends('layouts.app')

@section('title', 'Commandes')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold">Liste des commandes</h2>
    <a href="{{ route('commercial.commandes.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Nouvelle commande</a>
</div>
<div class="mb-4 flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
    <div class="flex gap-2 flex-wrap">
        <a href="{{ route('commercial.commandes.index', array_filter(['q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ !request('statut') ? 'bg-slate-200' : 'bg-slate-100 hover:bg-slate-200' }}">Toutes</a>
        <a href="{{ route('commercial.commandes.index', array_filter(['statut' => 'en_attente', 'q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ request('statut') === 'en_attente' ? 'bg-amber-200' : 'bg-slate-100 hover:bg-slate-200' }}">En attente</a>
        <a href="{{ route('commercial.commandes.index', array_filter(['statut' => 'validee', 'q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ request('statut') === 'validee' ? 'bg-green-200' : 'bg-slate-100 hover:bg-slate-200' }}">Validées</a>
        <a href="{{ route('commercial.commandes.index', array_filter(['statut' => 'refusee', 'q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ request('statut') === 'refusee' ? 'bg-red-200' : 'bg-slate-100 hover:bg-slate-200' }}">Refusées</a>
        <a href="{{ route('commercial.commandes.index', array_filter(['statut' => 'annulee', 'q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ request('statut') === 'annulee' ? 'bg-slate-300' : 'bg-slate-100 hover:bg-slate-200' }}">Annulées</a>
    </div>

    <form method="GET" action="{{ route('commercial.commandes.index') }}" class="flex gap-2 items-center">
        @if(request('statut'))
            <input type="hidden" name="statut" value="{{ request('statut') }}">
        @endif
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par client..." class="px-3 py-2 border rounded-lg" style="width: 300px;">
        <button class="px-3 py-2 bg-slate-600 text-white rounded-lg">Rechercher</button>
        @if(request('q'))
            <a href="{{ route('commercial.commandes.index', array_filter(['statut' => request('statut')])) }}" class="px-3 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Effacer</a>
        @endif
    </form>
</div>
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">N°</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Client</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Statut</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Montant</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($commandes as $commande)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap font-medium">#{{ $commande->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $commande->dateCommandeFormatee() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $commande->client->nomComplet() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($commande->statut === 'en_attente')
                            <span class="px-2 py-1 text-xs font-medium bg-amber-100 text-amber-800 rounded">En attente</span>
                        @elseif($commande->statut === 'validee')
                            <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded">Validée</span>
                        @elseif($commande->statut === 'refusee')
                            <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded">Refusée</span>
                        @elseif($commande->statut === 'annulee')
                            <span class="px-2 py-1 text-xs font-medium bg-slate-200 text-slate-800 rounded">Annulée</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">{{ number_format($commande->montant_total, 0, ',', ' ') }} DA</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                        <a href="{{ route('commercial.commandes.show', $commande) }}" class="text-blue-600 hover:underline">Voir</a>
                        @if($commande->statut === 'en_attente')
                            <a href="{{ route('commercial.commandes.edit', $commande) }}" class="text-slate-600 hover:underline">Modifier</a>
                            <form action="{{ route('commercial.commandes.validate', $commande) }}" method="POST" class="inline">@csrf<button type="submit" class="text-green-600 hover:underline">Valider</button></form>
                            <form action="{{ route('commercial.commandes.refuse', $commande) }}" method="POST" class="inline">@csrf<button type="submit" class="text-red-600 hover:underline">Refuser</button></form>
                            <form action="{{ route('commercial.commandes.cancel', $commande) }}" method="POST" class="inline" onsubmit="return confirm('Annuler cette commande ?');">@csrf<button type="submit" class="text-slate-600 hover:underline">Annuler</button></form>
                        @endif
                        @if($commande->statut === 'validee')
                            <a href="{{ route('commercial.commandes.bon', $commande) }}" target="_blank" class="text-slate-600 hover:underline">Bon de commande</a>
                            <a href="{{ route('commercial.commandes.facture', $commande) }}" target="_blank" class="text-slate-600 hover:underline">Facture</a>
                            <form action="{{ route('commercial.commandes.cancel', $commande) }}" method="POST" class="inline" onsubmit="return confirm('Annuler cette commande validée ? Une livraison planifiée sera supprimée.');">@csrf<button type="submit" class="text-slate-600 hover:underline">Annuler la commande</button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-slate-500">Aucune commande.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-3 border-t border-slate-200">{{ $commandes->links() }}</div>
</div>
@endsection
