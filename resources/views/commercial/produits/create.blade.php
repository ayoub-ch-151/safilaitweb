@extends('layouts.app')

@section('title', 'Ajouter un produit')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('commercial.produits.store') }}" class="bg-white rounded-xl shadow p-6 space-y-4">
        @csrf
        <div>
            <label for="nom" class="block text-sm font-medium text-slate-700 mb-1">Nom du produit</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            @error('nom')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="prix_unitaire" class="block text-sm font-medium text-slate-700 mb-1">Prix unitaire</label>
            <input type="number" step="0.01" min="0" name="prix_unitaire" id="prix_unitaire" value="{{ old('prix_unitaire') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            @error('prix_unitaire')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Ajouter</button>
            <a href="{{ route('commercial.produits.index') }}" class="px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50">Annuler</a>
        </div>
    </form>
</div>
@endsection
