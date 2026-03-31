@extends('layouts.app')

@section('title', 'Camions')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold">Liste des camions</h2>
    <a href="{{ route('logistique.camions.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Nouveau camion</a>
</div>
<div class="mb-4 flex flex-col md:flex-row gap-3 md:items-center md:justify-between">
    <div class="flex gap-2 flex-wrap">
        <a href="{{ route('logistique.camions.index', array_filter(['q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ !request('etat') ? 'bg-slate-200' : 'bg-slate-100 hover:bg-slate-200' }}">Tous</a>
        <a href="{{ route('logistique.camions.index', array_filter(['etat' => 'disponible', 'q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ request('etat') === 'disponible' ? 'bg-green-200' : 'bg-slate-100 hover:bg-slate-200' }}">Disponibles</a>
        <a href="{{ route('logistique.camions.index', array_filter(['etat' => 'en_utilisation', 'q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ request('etat') === 'en_utilisation' ? 'bg-amber-200' : 'bg-slate-100 hover:bg-slate-200' }}">En utilisation</a>
        <a href="{{ route('logistique.camions.index', array_filter(['etat' => 'en_maintenance', 'q' => request('q')])) }}" class="px-3 py-1.5 rounded-lg {{ request('etat') === 'en_maintenance' ? 'bg-slate-300' : 'bg-slate-100 hover:bg-slate-200' }}">En maintenance</a>
    </div>
    <form method="GET" action="{{ route('logistique.camions.index') }}" class="flex gap-2 items-center flex-wrap">
        @if(request('etat'))
            <input type="hidden" name="etat" value="{{ request('etat') }}">
        @endif
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher par matricule…" class="px-3 py-2 border rounded-lg" style="width: 300px;">
        <button type="submit" class="px-3 py-2 bg-slate-600 text-white rounded-lg">Rechercher</button>
        @if(request('q'))
            <a href="{{ route('logistique.camions.index', array_filter(['etat' => request('etat')])) }}" class="px-3 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Effacer</a>
        @endif
    </form>
</div>
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Matricule</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Capacité</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">État</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($camions as $camion)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $camion->matricule }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $camion->capacite ? number_format($camion->capacite, 0, ',', ' ') . ' t' : '—' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($camion->etat === 'disponible')
                            <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded">Disponible</span>
                        @elseif($camion->etat === 'en_utilisation')
                            <span class="px-2 py-1 text-xs font-medium bg-amber-100 text-amber-800 rounded">En utilisation</span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium bg-slate-100 text-slate-800 rounded">En maintenance</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <a href="{{ route('logistique.camions.edit', $camion) }}" class="text-blue-600 hover:underline">Modifier</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">Aucun camion.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-3 border-t border-slate-200">{{ $camions->links() }}</div>
</div>
@endsection
