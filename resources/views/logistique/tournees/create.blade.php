@extends('layouts.app')

@section('title', 'Nouvelle tournée')

@section('content')
<div class="max-w-md">
    <form method="POST" action="{{ route('logistique.tournees.store') }}" class="bg-white rounded-xl shadow p-6 space-y-4">
        @csrf
        <div>
            <label for="date_tournee" class="block text-sm font-medium text-slate-700 mb-1">Date de la tournée *</label>
            <input type="date" name="date_tournee" id="date_tournee" value="{{ old('date_tournee', date('Y-m-d')) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            @error('date_tournee')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="chauffeur_id" class="block text-sm font-medium text-slate-700 mb-1">Chauffeur *</label>
            <select name="chauffeur_id" id="chauffeur_id" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                <option value="">— Choisir —</option>
                @foreach($chauffeurs as $ch)
                    <option value="{{ $ch->id }}" {{ old('chauffeur_id') == $ch->id ? 'selected' : '' }}>{{ $ch->nomComplet() }}{{ $ch->telephone ? ' — ' . $ch->telephone : '' }}</option>
                @endforeach
            </select>
            @error('chauffeur_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            @if($chauffeurs->isEmpty())
                <p class="text-amber-600 text-sm mt-1">Aucun chauffeur disponible. Ajoutez un chauffeur ou marquez-le comme disponible.</p>
            @endif
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Créer</button>
            <a href="{{ route('logistique.tournees.index') }}" class="px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Annuler</a>
        </div>
    </form>
</div>
@endsection
