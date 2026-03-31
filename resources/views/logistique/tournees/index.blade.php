@extends('layouts.app')

@section('title', 'Tournées')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold">Fiches de tournée</h2>
    <a href="{{ route('logistique.tournees.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Nouvelle tournée</a>
</div>
<form method="GET" action="{{ route('logistique.tournees.index') }}" class="mb-4 flex flex-wrap gap-2 items-center justify-end">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Chauffeur ou date (JJ/MM/AAAA)…" class="px-3 py-2 border rounded-lg" style="width: 300px;">
    <button type="submit" class="px-3 py-2 bg-slate-600 text-white rounded-lg">Rechercher</button>
    @if(request('q'))
        <a href="{{ route('logistique.tournees.index') }}" class="px-3 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Effacer</a>
    @endif
</form>
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Chauffeur</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Livraisons</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($tournees as $tournee)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $tournee->date_tournee->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $tournee->chauffeur?->nomComplet() ?? '—' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">{{ $tournee->livraisons->count() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                        <a href="{{ route('logistique.tournees.show', $tournee) }}" class="text-blue-600 hover:underline">Voir</a>
                        <a href="{{ route('logistique.tournees.fiche', $tournee) }}" target="_blank" class="text-slate-600 hover:underline">Fiche tournée</a>
                        <form action="{{ route('logistique.tournees.destroy', $tournee) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette tournée ? Les livraisons seront détachées et le chauffeur redeviendra disponible.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">Aucune tournée.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-3 border-t border-slate-200">{{ $tournees->links() }}</div>
</div>
@endsection
