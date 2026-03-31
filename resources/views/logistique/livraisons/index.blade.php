@extends('layouts.app')

@section('title', 'Livraisons')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold">Liste des livraisons</h2>
    <a href="{{ route('logistique.livraisons.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Planifier une livraison</a>
</div>
<div class="mb-4 flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
    <div class="flex gap-2 flex-wrap">
        <a href="{{ route('logistique.livraisons.index', array_filter(['q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ !request('statut') ? 'bg-slate-200' : 'bg-slate-100 hover:bg-slate-200' }}">Toutes</a>
        <a href="{{ route('logistique.livraisons.index', array_filter(['statut' => 'planifiee', 'q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ request('statut') === 'planifiee' ? 'bg-slate-200' : 'bg-slate-100 hover:bg-slate-200' }}">Planifiées</a>
        <a href="{{ route('logistique.livraisons.index', array_filter(['statut' => 'en_cours', 'q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ request('statut') === 'en_cours' ? 'bg-amber-200' : 'bg-slate-100 hover:bg-slate-200' }}">En cours</a>
        <a href="{{ route('logistique.livraisons.index', array_filter(['statut' => 'livree', 'q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ request('statut') === 'livree' ? 'bg-green-200' : 'bg-slate-100 hover:bg-slate-200' }}">Livrées</a>
        <a href="{{ route('logistique.livraisons.index', array_filter(['statut' => 'non_livree', 'q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ request('statut') === 'non_livree' ? 'bg-red-200' : 'bg-slate-100 hover:bg-slate-200' }}">Non livrées</a>
        <a href="{{ route('logistique.livraisons.index', array_filter(['statut' => 'refusee', 'q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ request('statut') === 'refusee' ? 'bg-orange-200' : 'bg-slate-100 hover:bg-slate-200' }}">Refusées</a>
    </div>
    <form method="GET" action="{{ route('logistique.livraisons.index') }}" class="flex gap-2 items-center flex-wrap">
        @if(request('statut'))
            <input type="hidden" name="statut" value="{{ request('statut') }}">
        @endif
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par client…" class="px-3 py-2 border rounded-lg" style="width: 300px;">
        <button type="submit" class="px-3 py-2 bg-slate-600 text-white rounded-lg">Rechercher</button>
        @if(request('q'))
            <a href="{{ route('logistique.livraisons.index', array_filter(['statut' => request('statut')])) }}" class="px-3 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Effacer</a>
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
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($livraisons as $livraison)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap font-medium">#{{ $livraison->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $livraison->date_livraison->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $livraison->commande->client->nomComplet() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if(in_array($livraison->statut, ['planifiee', 'planifiée'], true))
                            <span class="px-2 py-1 text-xs font-medium bg-slate-100 text-slate-800 rounded">Planifiée</span>
                        @elseif(in_array($livraison->statut, ['en_cours', 'en cours'], true))
                            <span class="px-2 py-1 text-xs font-medium bg-amber-100 text-amber-800 rounded">En cours</span>
                        @elseif(in_array($livraison->statut, ['non_livree', 'non livree', 'non livrée'], true))
                            <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded">Non livrée</span>
                        @elseif(in_array($livraison->statut, ['refusee', 'refusée'], true))
                            <span class="px-2 py-1 text-xs font-medium bg-orange-100 text-orange-800 rounded">Refusée</span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded">Livrée</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <a href="{{ route('logistique.livraisons.show', $livraison) }}" class="text-blue-600 hover:underline">Voir</a>
                        @if(in_array($livraison->statut, ['planifiee', 'planifiée'], true))
                            <a href="{{ route('logistique.livraisons.edit', $livraison) }}" class="text-amber-600 hover:underline ml-2">Modifier</a>
                        @endif
                        <a href="{{ route('logistique.livraisons.bon', $livraison) }}" target="_blank" class="text-slate-600 hover:underline ml-2">Bon de livraison</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Aucune livraison.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-3 border-t border-slate-200">{{ $livraisons->links() }}</div>
</div>
@endsection
