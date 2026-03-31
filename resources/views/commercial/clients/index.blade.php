@extends('layouts.app')

@section('title', 'Clients')

@section('content')
<div class="flex flex-col gap-3 md:flex-row md:justify-between md:items-center mb-6">
    <div>
        <h2 class="text-xl font-semibold">Liste des clients</h2>
        <div class="mt-2 flex flex-wrap gap-2 text-sm">
            <a href="{{ route('commercial.clients.index', array_merge(request()->except('page'), ['status' => null])) }}" class="px-2 py-1 rounded-full {{ request('status') === null ? 'bg-slate-700 text-white' : 'bg-slate-200 text-slate-700' }}">Tous</a>
            <a href="{{ route('commercial.clients.index', array_merge(request()->except('page'), ['status' => 'approuve'])) }}" class="px-2 py-1 rounded-full {{ request('status') === 'approuve' ? 'bg-green-700 text-white' : 'bg-slate-200 text-slate-700' }}">Approuvés</a>
            <a href="{{ route('commercial.clients.index', array_merge(request()->except('page'), ['status' => 'attente'])) }}" class="px-2 py-1 rounded-full {{ request('status') === 'attente' ? 'bg-amber-700 text-white' : 'bg-slate-200 text-slate-700' }}">En attente</a>
            <a href="{{ route('commercial.clients.index', array_merge(request()->except('page'), ['status' => 'bloque'])) }}" class="px-2 py-1 rounded-full {{ request('status') === 'bloque' ? 'bg-red-700 text-white' : 'bg-slate-200 text-slate-700' }}">Bloqués</a>
        </div>
    </div>
    <div class="flex flex-wrap gap-2 items-center">
        <form method="GET" action="{{ route('commercial.clients.index') }}" class="flex gap-2">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Recherche..." class="px-3 py-2 border rounded-lg">
            <button class="px-3 py-2 bg-slate-600 text-white rounded-lg">Filtrer</button>
        </form>
        <a href="{{ route('commercial.clients.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Nouveau client</a>
    </div>
</div>
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Nom</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Téléphone</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Statut</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($clients as $client)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $client->nomComplet() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $client->telephone ?? '—' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($client->bloque)
                            <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded">Bloqué</span>
                        @elseif($client->approuve)
                            <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded">Approuvé</span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium bg-amber-100 text-amber-800 rounded">En attente</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                        <a href="{{ route('commercial.clients.show', $client) }}" class="text-blue-600 hover:underline">Voir</a>
                        <a href="{{ route('commercial.clients.edit', $client) }}" class="text-slate-600 hover:underline">Modifier</a>
                        @if(!$client->approuve && !$client->bloque)
                            <form action="{{ route('commercial.clients.approve', $client) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:underline">Approuver</button>
                            </form>
                        @endif
                        <form action="{{ route('commercial.clients.destroy', $client) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce client ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">Aucun client.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-3 border-t border-slate-200">{{ $clients->links() }}</div>
</div>
@endsection
