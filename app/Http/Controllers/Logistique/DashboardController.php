<?php

namespace App\Http\Controllers\Logistique;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\FicheTournee;
use App\Models\Livraison;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $livraisonsCount = Livraison::count();
        $livraisonsEnCours = Livraison::where('statut', Livraison::STATUT_EN_COURS)->count();
        $livraisonsLivrees = Livraison::where('statut', Livraison::STATUT_LIVREE)->count();
        $tourneesCount = FicheTournee::count();
        // "Non planifiées" = commandes validées sans livraison associée.
        $commandesNonPlanifiees = Commande::where('statut', Commande::STATUT_VALIDEE)
            ->whereDoesntHave('livraison')
            ->count();

        // "Non livrées" = commandes qui ont une livraison dont le statut n'est pas livrée.
        $commandesNonLivrees = Commande::whereHas('livraison', function ($q) {
            $q->where('statut', '!=', Livraison::STATUT_LIVREE);
        })->count();

        return view(
            'logistique.dashboard',
            compact(
                'livraisonsCount',
                'livraisonsEnCours',
                'livraisonsLivrees',
                'tourneesCount',
                'commandesNonPlanifiees',
                'commandesNonLivrees',
            ),
        );
    }
}
