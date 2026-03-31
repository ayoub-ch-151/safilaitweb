@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="space-y-8">
    <div>
        <h2 class="text-lg font-semibold text-slate-800 mb-3">Clients</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-slate-500 text-sm font-medium">Total</h3>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $clientsCount }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-slate-500 text-sm font-medium">Approuvés</h3>
                <p class="text-2xl font-bold text-green-600 mt-1">{{ $clientsApprouves }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-slate-500 text-sm font-medium">En attente</h3>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $clientsEnAttente }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-slate-500 text-sm font-medium">Bloqués</h3>
                <p class="text-2xl font-bold text-red-600 mt-1">{{ $clientsBloques }}</p>
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-slate-800 mb-3">Commandes</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-slate-500 text-sm font-medium">Total</h3>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $commandesCount }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-slate-500 text-sm font-medium">En attente</h3>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $commandesEnAttente }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-slate-500 text-sm font-medium">Validées</h3>
                <p class="text-2xl font-bold text-green-600 mt-1">{{ $commandesValidees }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-slate-500 text-sm font-medium">Refusées</h3>
                <p class="text-2xl font-bold text-orange-600 mt-1">{{ $commandesRefusees }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-slate-500 text-sm font-medium">Annulées</h3>
                <p class="text-2xl font-bold text-slate-600 mt-1">{{ $commandesAnnulees }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
