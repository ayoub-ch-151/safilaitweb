@extends('layouts.app')

@section('title', 'Produits')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
    <h2 class="text-xl font-semibold">Liste des produits</h2>
    <div class="flex gap-2 items-center">
        <form method="GET" action="{{ route('commercial.produits.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher produit..." class="px-3 py-2 border rounded-lg">
            <button class="px-3 py-2 bg-slate-600 text-white rounded-lg">Filtrer</button>
        </form>
        <a href="{{ route('commercial.produits.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Ajouter produit</a>
    </div>
</div>
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Nom</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Prix Unitaire</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @forelse($produits as $produit)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $produit->nom }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">{{ number_format($produit->prix_unitaire, 2, ',', ' ') }} DA</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <a href="{{ route('commercial.produits.edit', $produit) }}" class="text-blue-600 hover:underline">Modifier</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-6 py-8 text-center text-slate-500">Aucun produit.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-3 border-t border-slate-200">{{ $produits->links() }}</div>
</div>
@endsection
