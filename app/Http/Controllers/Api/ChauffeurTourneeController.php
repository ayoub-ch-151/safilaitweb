<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FicheTournee;
use Illuminate\Http\Request;

class ChauffeurTourneeController extends Controller
{
    public function index(Request $request)
    {
        $chauffeur = $request->user();
        $chauffeurId = $chauffeur->id;

        $fiches = FicheTournee::query()
            ->where('chauffeur_id', $chauffeurId)
            ->withCount('livraisons')
            ->orderByDesc('date_tournee')
            ->get();

        $items = $fiches->map(static function (FicheTournee $fiche) {
            return [
                'id' => $fiche->id,
                'date_tournee' => $fiche->date_tournee?->format('Y-m-d'),
                'nombre_livraisons' => $fiche->livraisons_count,
            ];
        })->values();

        return response()->json([
            // Backward compatible: latest tournee (or null)
            'tournee' => $items->first() ?? null,
            // New: all tournees
            'tournees' => $items,
        ]);
    }
}

