@extends('layouts.app')

@section('title', 'Modifier la livraison')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('logistique.livraisons.update', $livraison) }}" class="bg-white rounded-xl shadow p-6 space-y-4">
        @csrf
        @method('PUT')

        <div class="bg-slate-50 p-4 rounded-lg">
            <h3 class="font-medium text-slate-800 mb-2">Commande associée</h3>
            <p class="text-sm text-slate-600">
                #{{ $livraison->commande->id }} — {{ $livraison->commande->client->nomComplet() }}
                ({{ $livraison->commande->dateCommandeFormatee() }})
            </p>
        </div>

        <div>
            <label for="date_livraison" class="block text-sm font-medium text-slate-700 mb-1">Date de livraison *</label>
            <input type="date" name="date_livraison" id="date_livraison" value="{{ old('date_livraison', $livraison->date_livraison->format('Y-m-d')) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            @error('date_livraison')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="camion_id" class="block text-sm font-medium text-slate-700 mb-1">Camion</label>
            <select name="camion_id" id="camion_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                <option value="">— Optionnel —</option>
                @foreach($camions as $cam)
                    <option value="{{ $cam->id }}" {{ old('camion_id', $livraison->camion_id) == $cam->id ? 'selected' : '' }}>{{ $cam->matricule }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="chauffeur_id" class="block text-sm font-medium text-slate-700 mb-1">Chauffeur</label>
            <select name="chauffeur_id" id="chauffeur_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                <option value="">— Optionnel —</option>
                @foreach($chauffeurs as $ch)
                    <option value="{{ $ch->id }}" {{ old('chauffeur_id', $livraison->chauffeur_id) == $ch->id ? 'selected' : '' }}>{{ $ch->nomComplet() }}{{ $ch->telephone ? ' — ' . $ch->telephone : '' }}</option>
                @endforeach
            </select>
            @error('chauffeur_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            @if($chauffeurs->isEmpty())
                <p class="text-amber-600 text-sm mt-1">Aucun chauffeur disponible. Ajoutez un chauffeur ou marquez-le comme disponible.</p>
            @endif
        </div>

        <div>
            <label for="tournee_id" class="block text-sm font-medium text-slate-700 mb-1">Tournée</label>
            <select name="tournee_id" id="tournee_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                <option value="">— Optionnel —</option>
                @foreach($tournees as $t)
                    <option value="{{ $t->id }}" {{ old('tournee_id', $livraison->tournee_id) == $t->id ? 'selected' : '' }}>Tournée {{ $t->date_tournee->format('d/m/Y') }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Modifier</button>
            <a href="{{ route('logistique.livraisons.show', $livraison) }}" class="px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Annuler</a>
        </div>
    </form>
</div>
@endsection