<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FicheTournee;
use App\Models\Livraison;
use Illuminate\Http\Request;

class ChauffeurLivraisonsController extends Controller
{
    public function index(Request $request)
    {
        $chauffeur = $request->user();
        $chauffeurId = $chauffeur->id;

        $tourneeId = $request->query('tournee_id');
        $ficheQuery = FicheTournee::query()->where('chauffeur_id', $chauffeurId);

        if (!empty($tourneeId)) {
            $ficheQuery->where('id', $tourneeId);
        }

        $fiche = $ficheQuery->orderByDesc('date_tournee')->first();

        if (!$fiche) {
            return response()->json([
                'livraisons' => [],
            ]);
        }

        $livraisons = Livraison::query()
            ->with(['commande.client'])
            ->where('tournee_id', $fiche->id)
            ->orderBy('date_livraison')
            ->get();

        $items = $livraisons->map(static function (Livraison $livraison) {
            $client = $livraison->commande?->client;

            return [
                'id' => $livraison->id,
                'tournee_id' => $livraison->tournee_id,
                'statut' => $livraison->statut,
                'refus_motif' => $livraison->refus_motif,
                'date_livraison' => $livraison->date_livraison?->format('Y-m-d'),
                'adresse' => $client?->adresse,
                'latitude' => $client?->latitude,
                'longitude' => $client?->longitude,
                'client' => $client ? [
                    'nom' => $client->nom,
                    'prenom' => $client->prenom,
                    'telephone' => $client->telephone,
                    'adresse' => $client->adresse,
                    'latitude' => $client->latitude,
                    'longitude' => $client->longitude,
                ] : null,
            ];
        })->values();

        return response()->json([
            'livraisons' => $items,
        ]);
    }
}

