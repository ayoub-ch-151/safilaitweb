<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('images/safilait-logo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-64 bg-slate-800 text-white flex-shrink-0 flex flex-col">
            <div class="p-4 border-b border-slate-700">
                <a href="{{ auth()->user()->isCommercial() ? route('commercial.dashboard') : route('logistique.dashboard') }}" class="flex items-center gap-2 text-xl font-bold">
                    <img src="{{ asset('images/safilait-logo.png') }}" alt="Safilait" class="h-10 w-auto max-w-[200px] object-contain">
                </a>
                <p class="text-slate-400 text-xs mt-1">
                    {{ auth()->user()->isCommercial() ? 'Commercial' : 'Logistique' }}
                </p>
            </div>
            <nav class="flex-1 p-3 space-y-1">
                @if(auth()->user()->isCommercial())
                    <a href="{{ route('commercial.dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('commercial.dashboard') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">Tableau de bord</a>
                    <a href="{{ route('commercial.clients.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('commercial.clients.*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">Clients</a>
                    <a href="{{ route('commercial.commandes.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('commercial.commandes.*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">Commandes</a>
                    <a href="{{ route('commercial.produits.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('commercial.produits.*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">Produits</a>
                @else
                    <a href="{{ route('logistique.dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('logistique.dashboard') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">Tableau de bord</a>
                    <a href="{{ route('logistique.livraisons.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('logistique.livraisons.*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">Livraisons</a>
                    <a href="{{ route('logistique.tournees.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('logistique.tournees.*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">Tournées</a>
                    <a href="{{ route('logistique.camions.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('logistique.camions.*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">Camions</a>
                    <a href="{{ route('logistique.chauffeurs.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('logistique.chauffeurs.*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">Chauffeurs</a>
                @endif
            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            {{-- Top bar --}}
            <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between">
                <div class="flex items-center gap-3 min-w-0">
                    <img src="{{ asset('images/safilait-logo.png') }}" alt="" class="hidden sm:block h-8 w-auto max-w-[160px] shrink-0 object-contain">
                    <h1 class="text-lg font-semibold truncate">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-600">{{ auth()->user()->nomComplet() }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-slate-600 hover:text-slate-900">Déconnexion</button>
                    </form>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 p-6 overflow-auto">
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
