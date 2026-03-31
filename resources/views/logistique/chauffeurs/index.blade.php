@extends('layouts.app')

@section('title', 'Chauffeurs')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold">Liste des chauffeurs</h2>
    <a href="{{ route('logistique.chauffeurs.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Nouveau chauffeur</a>
</div>

@php
    $chauffeurQ = request()->filled('q') ? ['q' => request('q')] : [];
@endphp
<div class="mb-4 flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
    <div class="flex gap-2 flex-wrap">
        <a href="{{ route('logistique.chauffeurs.index', $chauffeurQ) }}" class="px-3 py-1.5 rounded-lg {{ request('disponible') === null ? 'bg-slate-200' : 'bg-slate-100 hover:bg-slate-200' }}">Tous</a>
        <a href="{{ route('logistique.chauffeurs.index', array_merge(['disponible' => 1], $chauffeurQ)) }}" class="px-3 py-1.5 rounded-lg {{ request('disponible') === '1' ? 'bg-green-200' : 'bg-slate-100 hover:bg-slate-200' }}">Disponibles</a>
        <a href="{{ route('logistique.chauffeurs.index', array_merge(['disponible' => 0], $chauffeurQ)) }}" class="px-3 py-1.5 rounded-lg {{ request('disponible') === '0' ? 'bg-amber-200' : 'bg-slate-100 hover:bg-slate-200' }}">Occupés</a>
    </div>
    <form method="GET" action="{{ route('logistique.chauffeurs.index') }}" class="flex gap-2 items-center flex-wrap">
        @if(request()->has('disponible'))
            <input type="hidden" name="disponible" value="{{ request('disponible') }}">
        @endif
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par nom…" class="px-3 py-2 border rounded-lg" style="width: 300px;">
        <button type="submit" class="px-3 py-2 bg-slate-600 text-white rounded-lg">Rechercher</button>
        @if(request('q'))
            <a href="{{ route('logistique.chauffeurs.index', request()->except('q')) }}" class="px-3 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Effacer</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Nom</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Téléphone</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Permis</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Statut</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($chauffeurs as $chauffeur)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $chauffeur->nomComplet() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $chauffeur->telephone ?? '—' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $chauffeur->numero_permis ?? '—' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($chauffeur->disponible)
                            <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded">Disponible</span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium bg-amber-100 text-amber-800 rounded">Occupé</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                        <a href="{{ route('logistique.chauffeurs.edit', $chauffeur) }}" class="text-blue-600 hover:underline">Modifier</a>
                        <form action="{{ route('logistique.chauffeurs.destroy', $chauffeur) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce chauffeur ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Aucun chauffeur.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-3 border-t border-slate-200">{{ $chauffeurs->links() }}</div>
</div>
@endsection

