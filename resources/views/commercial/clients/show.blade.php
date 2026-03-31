@extends('layouts.app')

@section('title', $client->nomComplet())

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold">Client : {{ $client->nomComplet() }}</h2>
    <div class="flex gap-2">
        <a href="{{ route('commercial.clients.edit', $client) }}" class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700">Modifier</a>
        @if(!$client->approuve)
            <form action="{{ route('commercial.clients.approve', $client) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Approuver</button>
            </form>
        @endif
    </div>
</div>
<div class="bg-white rounded-xl shadow p-6 space-y-3">
    <p><span class="text-slate-500">Téléphone :</span> {{ $client->telephone ?? '—' }}</p>
    <p><span class="text-slate-500">Adresse :</span> {{ $client->adresse ?? '—' }}</p>
    @if($client->latitude && $client->longitude)
        <p><span class="text-slate-500">Coordonnées :</span> {{ $client->latitude }}, {{ $client->longitude }}</p>
    @endif
    <p>
        <span class="text-slate-500">Statut :</span>
        @if($client->approuve)
            <span class="text-green-600 font-medium">Approuvé</span>
        @else
            <span class="text-amber-600 font-medium">En attente d'approbation</span>
        @endif
    </p>
</div>
@endsection
