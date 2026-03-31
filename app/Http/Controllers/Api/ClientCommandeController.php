<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Produit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientCommandeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var Client $client */
        $client = $request->user();

        $commandes = $client->commandes()
            ->with(['produits', 'livraison'])
            ->orderByDesc('date_commande')
            ->get();

        return response()->json($commandes);
    }

    public function show(Request $request, Commande $commande): JsonResponse
    {
        /** @var Client $client */
        $client = $request->user();

        if ((int) $commande->client_id !== (int) $client->id) {
            abort(403, 'Accès non autorisé');
        }

        $commande->load(['produits', 'livraison']);

        return response()->json([
            'commande' => $commande,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        /** @var Client $client */
        $client = $request->user();

        if (! $client->approuve || $client->bloque) {
            abort(403, 'Compte non autorisé à passer commande');
        }

        $validated = $request->validate([
            'date_commande' => ['required', 'date'],
            'produits' => ['required', 'array', 'min:1'],
            'produits.*.produit_id' => ['required', 'exists:produits,id'],
            'produits.*.quantite' => ['required', 'integer', 'min:1'],
        ]);

        $commande = DB::transaction(function () use ($validated, $client): Commande {
            $commande = Commande::create([
                'client_id' => $client->id,
                'date_commande' => $validated['date_commande'],
                'statut' => Commande::STATUT_ATTENTE,
                'montant_total' => 0,
                'agent_commercial_id' => null,
            ]);

            foreach ($validated['produits'] as $item) {
                $produit = Produit::findOrFail($item['produit_id']);
                $commande->produits()->attach($produit->id, ['quantite' => $item['quantite']]);
            }

            $commande->recalculerMontantTotal();

            return $commande->fresh(['produits', 'livraison']);
        });

        return response()->json([
            'message' => 'Commande créée',
            'commande' => $commande,
        ], 201);
    }
}
