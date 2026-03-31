@extends('layouts.app')

@section('title', 'Modifier le chauffeur')

@section('content')
<div class="max-w-md">
    <form method="POST" action="{{ route('logistique.chauffeurs.update', $chauffeur) }}" class="bg-white rounded-xl shadow p-6 space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label for="nom" class="block text-sm font-medium text-slate-700 mb-1">Nom *</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom', $chauffeur->nom) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @error('nom')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="prenom" class="block text-sm font-medium text-slate-700 mb-1">Prénom *</label>
                <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $chauffeur->prenom) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @error('prenom')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="telephone" class="block text-sm font-medium text-slate-700 mb-1">Téléphone</label>
                <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $chauffeur->telephone) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @error('telephone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $chauffeur->email) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
                <input type="password" name="password" id="password" class="w-full px-3 py-2 border border-slate-300 rounded-lg" placeholder="Laisser vide pour ne pas changer">
                @error('password')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-3 py-2 border border-slate-300 rounded-lg" placeholder="Laisser vide pour ne pas changer">
                @error('password_confirmation')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="numero_permis" class="block text-sm font-medium text-slate-700 mb-1">Numéro de permis</label>
                <input type="text" name="numero_permis" id="numero_permis" value="{{ old('numero_permis', $chauffeur->numero_permis) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @error('numero_permis')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="disponible" id="disponible" value="1" class="rounded border-slate-300 text-blue-600" {{ old('disponible', $chauffeur->disponible) ? 'checked' : '' }}>
                <label for="disponible" class="text-sm text-slate-700">Disponible</label>
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Enregistrer</button>
            <a href="{{ route('logistique.chauffeurs.index') }}" class="px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Annuler</a>
        </div>
    </form>
</div>
@endsection

