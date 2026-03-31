<?php

namespace App\Http\Controllers\Commercial;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Commande;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $clientsCount = Client::count();
        $clientsApprouves = Client::where('approuve', true)->count();
        $clientsEnAttente = Client::where('approuve', false)->count();
        $clientsBloques = Client::where('bloque', true)->count();

        $commandesCount = Commande::count();
        $commandesEnAttente = Commande::where('statut', Commande::STATUT_ATTENTE)->count();
        $commandesValidees = Commande::where('statut', Commande::STATUT_VALIDEE)->count();
        $commandesRefusees = Commande::where('statut', Commande::STATUT_REFUSEE)->count();
        $commandesAnnulees = Commande::where('statut', Commande::STATUT_ANNULEE)->count();

        return view('commercial.dashboard', compact(
            'clientsCount',
            'clientsApprouves',
            'clientsEnAttente',
            'clientsBloques',
            'commandesCount',
            'commandesEnAttente',
            'commandesValidees',
            'commandesRefusees',
            'commandesAnnulees',
        ));
    }
}
