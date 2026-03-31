@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-slate-500 text-sm font-medium">Livraisons</h3>
        <p class="text-2xl font-bold text-slate-800 mt-1">{{ $livraisonsCount }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-slate-500 text-sm font-medium">En cours</h3>
        <p class="text-2xl font-bold text-amber-600 mt-1">{{ $livraisonsEnCours }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-slate-500 text-sm font-medium">Livrées</h3>
        <p class="text-2xl font-bold text-green-600 mt-1">{{ $livraisonsLivrees }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-slate-500 text-sm font-medium">Tournées</h3>
        <p class="text-2xl font-bold text-slate-800 mt-1">{{ $tourneesCount }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-slate-500 text-sm font-medium">Commandes non planifiées</h3>
        <p class="text-2xl font-bold text-slate-800 mt-1">{{ $commandesNonPlanifiees }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-slate-500 text-sm font-medium">Commandes non livrées</h3>
        <p class="text-2xl font-bold text-slate-800 mt-1">{{ $commandesNonLivrees }}</p>
    </div>
</div>
@endsection
