<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chauffeur;
use App\Models\Livraison;
use Illuminate\Http\Request;

class LivraisonStatusController extends Controller
{
    public function updateStatus(Request $request)
    {
        $chauffeur = $request->user();
        $chauffeurId = $chauffeur->id;

        $validated = $request->validate([
            'livraison_id' => ['required', 'integer', 'exists:livraisons,id'],
            'statut' => ['required', 'string', 'max:50'],
            'motif_refus' => ['nullable', 'string', 'max:2000'],
        ]);

        /** @var Livraison $livraison */
        $livraison = Livraison::query()->with('tournee')->findOrFail($validated['livraison_id']);

        $tourneeChauffeurId = $livraison->tournee?->chauffeur_id;

        if ($tourneeChauffeurId !== (int) $chauffeurId) {
            return response()->json([
                'message' => 'Non autorisé',
            ], 403);
        }

        $normalizedStatut = $this->normalizeStatut((string) $validated['statut']);
        $motifRefus = isset($validated['motif_refus'])
            ? (is_string($validated['motif_refus']) ? trim($validated['motif_refus']) : null)
            : null;

        if ($normalizedStatut === Livraison::STATUT_REFUSEE && ($motifRefus == null || $motifRefus === '')) {
            return response()->json([
                'message' => 'Motif de refus requis',
            ], 422);
        }

        $livraison->statut = $normalizedStatut;
        $rawStatutLower = strtolower(trim((string) $validated['statut']));
        if ($normalizedStatut === Livraison::STATUT_NON_LIVREE && ($motifRefus == null || $motifRefus === '')) {
            // Default motif when driver marks client absent.
            if (str_contains($rawStatutLower, 'absent')) {
                $motifRefus = 'Client absent';
            }
        }

        if (in_array($normalizedStatut, [Livraison::STATUT_REFUSEE, Livraison::STATUT_NON_LIVREE], true)) {
            $livraison->refus_motif = ($motifRefus !== null && $motifRefus !== '') ? $motifRefus : null;
        } else {
            $livraison->refus_motif = null;
        }

        // Ensure delivery belongs to the authenticated chauffeur.
        if (empty($livraison->chauffeur_id)) {
            $livraison->chauffeur_id = $chauffeurId;
        }
        $livraison->save();

        // Chauffeur availability: based on ALL his livraisons (not by tournee).
        // "Done" statuses are terminal: livree / non_livree / refusee.
        $hasActive = Livraison::query()
            ->where('chauffeur_id', $chauffeurId)
            ->whereIn('statut', [Livraison::STATUT_PLANIFIEE, Livraison::STATUT_EN_COURS])
            ->exists();

        Chauffeur::whereKey($chauffeurId)->update([
            'disponible' => !$hasActive,
        ]);

        return response()->json([
            'message' => 'Statut mis à jour',
        ]);
    }

    private function normalizeStatut(string $statut): string
    {
        $s = trim($statut);
        $lower = strtolower($s);

        return match (true) {
            // Planifié
            str_contains($lower, 'planifie') => Livraison::STATUT_PLANIFIEE,

            // En cours (support both "en_cours" and "en cours")
            $lower === 'en_cours' || $lower === 'en cours' => Livraison::STATUT_EN_COURS,

            // Livrée
            $lower === 'livree' || $lower === 'livrée' => Livraison::STATUT_LIVREE,

            // Non livrée
            str_contains($lower, 'non') && (str_contains($lower, 'livree') || str_contains($lower, 'livrée') || str_contains($lower, 'livree')) => Livraison::STATUT_NON_LIVREE,
            $lower === 'non_livree' || $lower === 'non livree' => Livraison::STATUT_NON_LIVREE,

            // Refusée
            $lower === 'refusee' || $lower === 'refusée' => Livraison::STATUT_REFUSEE,

            // Fallback: return raw to avoid losing existing legacy values.
            default => $s,
        };
    }
}

