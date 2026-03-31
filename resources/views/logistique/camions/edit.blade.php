@extends('layouts.app')

@section('title', 'Modifier le camion')

@section('content')
<div class="max-w-md">
    <form method="POST" action="{{ route('logistique.camions.update', $camion) }}" class="bg-white rounded-xl shadow p-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="matricule" class="block text-sm font-medium text-slate-700 mb-1">Matricule *</label>
            <input type="text" name="matricule" id="matricule" value="{{ old('matricule', $camion->matricule) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            @error('matricule')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="capacite" class="block text-sm font-medium text-slate-700 mb-1">Capacité (tonnes)</label>
            <input type="number" step="0.01" name="capacite" id="capacite" value="{{ old('capacite', $camion->capacite) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            @error('capacite')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="etat" class="block text-sm font-medium text-slate-700 mb-1">État *</label>
            <select name="etat" id="etat" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                <option value="disponible" {{ old('etat', $camion->etat) === 'disponible' ? 'selected' : '' }}>Disponible</option>
                <option value="en_utilisation" {{ old('etat', $camion->etat) === 'en_utilisation' ? 'selected' : '' }}>En utilisation</option>
                <option value="en_maintenance" {{ old('etat', $camion->etat) === 'en_maintenance' ? 'selected' : '' }}>En maintenance</option>
            </select>
            @error('etat')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Enregistrer</button>
            <a href="{{ route('logistique.camions.index') }}" class="px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Annuler</a>
        </div>
    </form>
</div>
@endsection
