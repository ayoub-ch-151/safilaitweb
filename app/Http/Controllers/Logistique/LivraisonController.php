<?php

namespace App\Http\Controllers\Logistique;

use App\Http\Controllers\Controller;
use App\Models\Camion;
use App\Models\Chauffeur;
use App\Models\Commande;
use App\Models\FicheTournee;
use App\Models\Livraison;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Barryvdh\DomPDF\Facade\Pdf;

class LivraisonController extends Controller
{
    public function index(Request $request): View
    {
        $query = Livraison::with(['commande.client', 'camion', 'tournee'])
            ->orderByDesc('date_livraison')
            ->orderByDesc('id');
        if ($request->filled('statut')) {
            $statut = (string) $request->statut;
            $lower = strtolower(trim($statut));
            $normalized = match (true) {
                str_contains($lower, 'planifie') => Livraison::STATUT_PLANIFIEE,
                $lower === 'en_cours' || $lower === 'en cours' => Livraison::STATUT_EN_COURS,
                $lower === 'livree' || $lower === 'livrée' => Livraison::STATUT_LIVREE,
                $lower === 'non_livree' || $lower === 'non livree' || $lower === 'non livrée' => Livraison::STATUT_NON_LIVREE,
                $lower === 'refusee' || $lower === 'refusée' => Livraison::STATUT_REFUSEE,
                default => $statut,
            };
            $variants = match ($normalized) {
                Livraison::STATUT_PLANIFIEE => ['planifiee', 'planifiée'],
                Livraison::STATUT_EN_COURS => ['en_cours', 'en cours'],
                Livraison::STATUT_LIVREE => ['livree', 'livrée'],
                Livraison::STATUT_NON_LIVREE => ['non_livree', 'non livree', 'non livrée'],
                Livraison::STATUT_REFUSEE => ['refusee', 'refusée'],
                default => null,
            };
            if ($variants) {
                $query->whereIn('statut', $variants);
            } else {
                $query->where('statut', $normalized);
            }
        }
        if ($request->filled('q')) {
            $needle = trim((string) $request->q);
            $query->whereHas('commande.client', function ($c) use ($needle) {
                $c->where('nom', 'like', '%' . $needle . '%')
                    ->orWhere('prenom', 'like', '%' . $needle . '%');
            });
        }
        $livraisons = $query->paginate(15)->withQueryString();
        return view('logistique.livraisons.index', compact('livraisons'));
    }

    public function create(): View
    {
        $commandesValidees = Commande::where('statut', Commande::STATUT_VALIDEE)
            ->whereDoesntHave('livraison')
            ->with('client')
            ->orderBy('date_commande')
            ->get();
        $camions = Camion::where('etat', 'disponible')->orderBy('matricule')->get();
        $tournees = FicheTournee::orderByDesc('date_tournee')->get();
        $chauffeurs = Chauffeur::where('disponible', true)->orderBy('nom')->orderBy('prenom')->get();
        return view('logistique.livraisons.create', compact('commandesValidees', 'camions', 'tournees', 'chauffeurs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'commande_id' => ['required', 'exists:commandes,id'],
            'date_livraison' => ['required', 'date'],
            'camion_id' => ['nullable', 'exists:camions,id'],
            'tournee_id' => ['nullable', 'exists:fiches_tournee,id'],
            'chauffeur_id' => ['nullable', 'exists:chauffeurs,id'],
        ]);

        $commande = Commande::findOrFail($validated['commande_id']);
        if ($commande->livraison) {
            return redirect()->back()->with('error', 'Cette commande a déjà une livraison.');
        }

        $livraison = Livraison::create([
            'commande_id' => $validated['commande_id'],
            'date_livraison' => $validated['date_livraison'],
            'statut' => Livraison::STATUT_PLANIFIEE,
            'camion_id' => $validated['camion_id'] ?? null,
            'tournee_id' => $validated['tournee_id'] ?? null,
            'chauffeur_id' => $validated['chauffeur_id'] ?? null,
        ]);

        if (! empty($validated['chauffeur_id'])) {
            Chauffeur::whereKey($validated['chauffeur_id'])->update(['disponible' => false]);
        }

        return redirect()->route('logistique.livraisons.index')->with('success', 'Livraison planifiée.');
    }

    public function show(Livraison $livraison): View
    {
        $livraison->load(['commande.client', 'commande.produits', 'camion', 'tournee', 'chauffeur']);
        return view('logistique.livraisons.show', compact('livraison'));
    }

    public function edit(Livraison $livraison): View
    {
        // Only allow editing planned deliveries
        if ($livraison->statut !== Livraison::STATUT_PLANIFIEE) {
            abort(403, 'Seules les livraisons planifiées peuvent être modifiées.');
        }

        $camions = Camion::where('etat', 'disponible')
            ->orWhere('id', $livraison->camion_id)
            ->orderBy('matricule')
            ->get();
        $tournees = FicheTournee::orderByDesc('date_tournee')->get();
        $chauffeurs = Chauffeur::where('disponible', true)
            ->orWhere('id', $livraison->chauffeur_id)
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('logistique.livraisons.edit', compact('livraison', 'camions', 'tournees', 'chauffeurs'));
    }

    public function update(Request $request, Livraison $livraison): RedirectResponse
    {
        // Only allow updating planned deliveries
        if ($livraison->statut !== Livraison::STATUT_PLANIFIEE) {
            abort(403, 'Seules les livraisons planifiées peuvent être modifiées.');
        }

        $validated = $request->validate([
            'date_livraison' => ['required', 'date'],
            'camion_id' => ['nullable', 'exists:camions,id'],
            'tournee_id' => ['nullable', 'exists:fiches_tournee,id'],
            'chauffeur_id' => ['nullable', 'exists:chauffeurs,id'],
        ]);

        // Handle chauffeur availability
        if ($livraison->chauffeur_id && $livraison->chauffeur_id !== $validated['chauffeur_id']) {
            Chauffeur::whereKey($livraison->chauffeur_id)->update(['disponible' => true]);
        }
        if (!empty($validated['chauffeur_id']) && $validated['chauffeur_id'] !== $livraison->chauffeur_id) {
            Chauffeur::whereKey($validated['chauffeur_id'])->update(['disponible' => false]);
        }

        $livraison->update($validated);

        return redirect()->route('logistique.livraisons.index')->with('success', 'Livraison modifiée.');
    }

    public function bonLivraison(Livraison $livraison): Response
    {
        $livraison->load(['commande.client', 'commande.produits', 'camion', 'tournee', 'chauffeur']);

        $pdf = Pdf::loadView('logistique.livraisons.bon-livraison', compact('livraison'));

        return $pdf->download('bon-livraison-' . $livraison->id . '.pdf');
    }
}
