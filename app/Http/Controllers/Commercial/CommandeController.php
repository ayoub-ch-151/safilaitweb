<?php

namespace App\Http\Controllers\Commercial;

use App\Http\Controllers\Controller;
use App\Models\Chauffeur;
use App\Models\Client;
use App\Models\Commande;
use App\Models\Livraison;
use App\Models\Produit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class CommandeController extends Controller
{
    public function updateStatut(Request $request, Commande $commande): RedirectResponse
    {
        $validated = $request->validate([
            'statut' => ['required', 'string', 'in:' . implode(',', [
                Commande::STATUT_ATTENTE,
                Commande::STATUT_VALIDEE,
                Commande::STATUT_REFUSEE,
                Commande::STATUT_ANNULEE,
            ])],
        ]);

        $nouveauStatut = $validated['statut'];
        if ($commande->statut === $nouveauStatut) {
            return redirect()->back();
        }

        $commande->update(['statut' => $nouveauStatut]);

        return redirect()->back()->with('success', 'Statut de la commande mis à jour.');
    }

    public function index(Request $request): View
    {
        $query = Commande::with(['client', 'agentCommercial'])
            ->orderByDesc('date_commande')
            ->orderByDesc('id');
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('q')) {
            $needle = trim((string) $request->q);
            $tokens = preg_split('/\s+/', $needle, -1, PREG_SPLIT_NO_EMPTY) ?: [];

            $query->whereHas('client', function ($q) use ($tokens) {
                foreach ($tokens as $token) {
                    $q->where(function ($qq) use ($token) {
                        $qq->where('nom', 'like', '%' . $token . '%')
                            ->orWhere('prenom', 'like', '%' . $token . '%');
                    });
                }
            });
        }

        $commandes = $query->paginate(15)->withQueryString();
        return view('commercial.commandes.index', compact('commandes'));
    }

    public function create(): View
    {
        $clients = Client::where('approuve', true)->where('bloque', false)->orderBy('nom')->get();
        $produits = Produit::orderBy('nom')->get();
        return view('commercial.commandes.create', compact('clients', 'produits'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => [
                'required',
                Rule::exists('clients', 'id')->where(fn ($q) => $q->where('bloque', false)),
            ],
            'date_commande' => ['required', 'date'],
            'produits' => ['required', 'array', 'min:1'],
            'produits.*.produit_id' => ['required', 'exists:produits,id'],
            'produits.*.quantite' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated) {
            $commande = Commande::create([
                'client_id' => $validated['client_id'],
                'date_commande' => $validated['date_commande'],
                'statut' => Commande::STATUT_ATTENTE,
                'montant_total' => 0,
                'agent_commercial_id' => Auth::id(),
            ]);
            foreach ($validated['produits'] as $item) {
                $produit = Produit::find($item['produit_id']);
                $commande->produits()->attach($produit->id, ['quantite' => $item['quantite']]);
            }
            $commande->recalculerMontantTotal();
        });

        return redirect()->route('commercial.commandes.index')->with('success', 'Commande créée.');
    }

    public function show(Commande $commande): View
    {
        $commande->load(['client', 'produits', 'agentCommercial']);
        return view('commercial.commandes.show', compact('commande'));
    }

    public function edit(Commande $commande): View
    {
        if ($commande->statut !== Commande::STATUT_ATTENTE) {
            abort(403, 'Seules les commandes en attente peuvent être modifiées.');
        }
        $commande->load('produits');
        $clients = Client::where('approuve', true)->where('bloque', false)->orderBy('nom')->get();
        $produits = Produit::orderBy('nom')->get();
        return view('commercial.commandes.edit', compact('commande', 'clients', 'produits'));
    }

    public function update(Request $request, Commande $commande): RedirectResponse
    {
        if ($commande->statut !== Commande::STATUT_ATTENTE) {
            abort(403, 'Seules les commandes en attente peuvent être modifiées.');
        }
        $validated = $request->validate([
            'client_id' => [
                'required',
                Rule::exists('clients', 'id')->where(fn ($q) => $q->where('bloque', false)),
            ],
            'date_commande' => ['required', 'date'],
            'produits' => ['required', 'array', 'min:1'],
            'produits.*.produit_id' => ['required', 'exists:produits,id'],
            'produits.*.quantite' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($commande, $validated) {
            $commande->update([
                'client_id' => $validated['client_id'],
                'date_commande' => $validated['date_commande'],
            ]);
            $commande->produits()->detach();
            foreach ($validated['produits'] as $item) {
                $commande->produits()->attach($item['produit_id'], ['quantite' => $item['quantite']]);
            }
            $commande->recalculerMontantTotal();
        });

        return redirect()->route('commercial.commandes.index')->with('success', 'Commande mise à jour.');
    }

    public function validateCommande(Commande $commande): RedirectResponse
    {
        if ($commande->statut !== Commande::STATUT_ATTENTE) {
            return redirect()->back()->with('error', 'Cette commande n\'est pas en attente.');
        }
        $commande->update(['statut' => Commande::STATUT_VALIDEE]);
        return redirect()->back()->with('success', 'Commande validée.');
    }

    public function refuse(Commande $commande): RedirectResponse
    {
        if ($commande->statut !== Commande::STATUT_ATTENTE) {
            return redirect()->back()->with('error', 'Cette commande n\'est pas en attente.');
        }
        $commande->update(['statut' => Commande::STATUT_REFUSEE]);
        return redirect()->back()->with('success', 'Commande refusée.');
    }

    public function cancel(Commande $commande): RedirectResponse
    {
        if (! in_array($commande->statut, [Commande::STATUT_ATTENTE, Commande::STATUT_VALIDEE], true)) {
            return redirect()->back()->with('error', 'Cette commande ne peut pas être annulée.');
        }

        if ($commande->statut === Commande::STATUT_VALIDEE) {
            $commande->load('livraison');
            $liv = $commande->livraison;
            if ($liv && $liv->statut !== Livraison::STATUT_PLANIFIEE) {
                return redirect()->back()->with(
                    'error',
                    'Impossible d\'annuler : la livraison est déjà en cours ou terminée.'
                );
            }
        }

        DB::transaction(function () use ($commande) {
            if ($commande->statut === Commande::STATUT_VALIDEE) {
                $commande->load('livraison');
                $liv = $commande->livraison;
                if ($liv) {
                    if ($liv->chauffeur_id) {
                        Chauffeur::whereKey($liv->chauffeur_id)->update(['disponible' => true]);
                    }
                    $liv->delete();
                }
            }
            $commande->update(['statut' => Commande::STATUT_ANNULEE]);
        });

        return redirect()->back()->with('success', 'Commande annulée.');
    }

    public function bonCommande(Commande $commande): View
    {
        $commande->load(['client', 'produits', 'agentCommercial']);
        return view('commercial.commandes.bon-commande', compact('commande'));
    }

    public function generateBonPdf(Commande $commande): Response
    {
        $commande->load(['client', 'produits', 'agentCommercial']);
        $pdf = Pdf::loadView('commercial.commandes.bon_pdf', compact('commande'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('bon_commande_' . $commande->id . '.pdf');
    }

    public function facture(Commande $commande): View
    {
        $commande->load(['client', 'produits', 'agentCommercial']);
        return view('commercial.commandes.facture', compact('commande'));
    }

    public function generateFacturePdf(Commande $commande): Response
    {
        $commande->load(['client', 'produits', 'agentCommercial']);
        $pdf = Pdf::loadView('commercial.commandes.facture_pdf', compact('commande'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('facture_' . $commande->id . '.pdf');
    }
}
