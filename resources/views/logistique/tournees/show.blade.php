@extends('layouts.app')

@section('title', 'Tournée du ' . $tournee->date_tournee->format('d/m/Y'))

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold">Tournée du {{ $tournee->date_tournee->format('d/m/Y') }}</h2>
    <a href="{{ route('logistique.tournees.fiche', $tournee) }}" target="_blank" class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700">Générer fiche tournée</a>
</div>
<div class="bg-white rounded-xl shadow p-6 space-y-4 mb-6">
    <p><span class="text-slate-500">Agent :</span> {{ $tournee->agentLogistique->nomComplet() }}</p>
    <p><span class="text-slate-500">Chauffeur :</span> {{ $tournee->chauffeur?->nomComplet() ?? '—' }}</p>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <h3 class="font-medium text-slate-700 mb-4">Assigner des livraisons à cette tournée</h3>
    <form method="POST" action="{{ route('logistique.tournees.assign-livraisons', $tournee) }}" class="mb-6">
        @csrf
        <div class="space-y-2 max-h-48 overflow-y-auto">
            @foreach($livraisonsPourAssignation as $liv)
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="livraison_ids[]" value="{{ $liv->id }}" {{ $liv->tournee_id == $tournee->id ? 'checked' : '' }}>
                    <span>Livraison #{{ $liv->id }} — {{ $liv->commande->client->nomComplet() }} ({{ $liv->date_livraison->format('d/m/Y') }})</span>
                </label>
            @endforeach
        </div>
        @if($livraisonsPourAssignation->isEmpty())
            <p class="text-slate-500 text-sm">Aucune livraison disponible à assigner.</p>
        @else
            <button type="submit" class="mt-3 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Enregistrer les assignations</button>
        @endif
    </form>

    <h3 class="font-medium text-slate-700 mb-2">Livraisons de cette tournée</h3>
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500">Livraison</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500">Client</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500">Camion</th>
                <th class="px-4 py-2 text-right text-xs font-medium text-slate-500">Assigner camion</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($tournee->livraisons as $liv)
                <tr>
                    <td class="px-4 py-2">#{{ $liv->id }}</td>
                    <td class="px-4 py-2">{{ $liv->commande->client->nomComplet() }}</td>
                    <td class="px-4 py-2">{{ $liv->camion?->matricule ?? '—' }}</td>
                    <td class="px-4 py-2 text-right">
                        <form method="POST" action="{{ route('logistique.tournees.assign-camion', $tournee) }}" class="inline flex gap-2 justify-end">
                            @csrf
                            <input type="hidden" name="livraison_id" value="{{ $liv->id }}">
                            <select name="camion_id" class="text-sm border border-slate-300 rounded px-2 py-1">
                                <option value="">—</option>
                                @foreach($camions as $cam)
                                    <option value="{{ $cam->id }}" {{ $liv->camion_id == $cam->id ? 'selected' : '' }}>{{ $cam->matricule }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="text-sm text-blue-600 hover:underline">OK</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Aucune livraison assignée.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
