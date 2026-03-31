<?php

namespace App\Http\Controllers\Logistique;

use App\Http\Controllers\Controller;
use App\Models\Camion;
use App\Models\Chauffeur;
use App\Models\FicheTournee;
use App\Models\Livraison;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\Response;
use Barryvdh\DomPDF\Facade\Pdf;

class TourneeController extends Controller
{
    public function index(Request $request): View
    {
        $query = FicheTournee::with(['chauffeur', 'livraisons.commande.client'])
            ->orderByDesc('date_tournee')
            ->orderByDesc('id');

        if ($request->filled('q')) {
            $needle = trim((string) $request->q);
            $parsedDate = null;
            foreach (['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'] as $fmt) {
                try {
                    $parsedDate = Carbon::createFromFormat($fmt, $needle)->startOfDay();
                    break;
                } catch (\Throwable) {
                }
            }

            $query->where(function ($qq) use ($needle, $parsedDate) {
                if ($parsedDate) {
                    $qq->whereDate('date_tournee', $parsedDate);
                }
                $qq->orWhereHas('chauffeur', function ($c) use ($needle) {
                    $c->where('nom', 'like', '%' . $needle . '%')
                        ->orWhere('prenom', 'like', '%' . $needle . '%');
                });
            });
        }

        $tournees = $query->paginate(15)->withQueryString();
        return view('logistique.tournees.index', compact('tournees'));
    }

    public function create(): View
    {
        $chauffeurs = Chauffeur::where('disponible', true)->orderBy('nom')->orderBy('prenom')->get();
        return view('logistique.tournees.create', compact('chauffeurs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date_tournee' => ['required', 'date'],
            'chauffeur_id' => ['required', 'exists:chauffeurs,id'],
        ]);

        $tournee = FicheTournee::create([
            'date_tournee' => $validated['date_tournee'],
            'agent_logistique_id' => auth()->id(),
            'chauffeur_id' => $validated['chauffeur_id'],
        ]);

        Chauffeur::whereKey($validated['chauffeur_id'])->update(['disponible' => false]);

        return redirect()->route('logistique.tournees.index')->with('success', 'Fiche de tournée créée.');
    }

    public function show(FicheTournee $tournee): View
    {
        $tournee->load(['agentLogistique', 'chauffeur', 'livraisons.commande.client', 'livraisons.camion', 'livraisons.chauffeur']);
        $livraisonsPourAssignation = Livraison::whereNull('tournee_id')
            ->orWhere('tournee_id', $tournee->id)
            ->with('commande.client')
            ->orderByDesc('date_livraison')
            ->get();
        $camions = Camion::orderBy('matricule')->get();
        return view('logistique.tournees.show', compact('tournee', 'livraisonsPourAssignation', 'camions'));
    }

    public function assignLivraisons(Request $request, FicheTournee $tournee): RedirectResponse
    {
        $validated = $request->validate([
            'livraison_ids' => ['nullable', 'array'],
            'livraison_ids.*' => ['exists:livraisons,id'],
        ]);

        Livraison::whereIn('id', $validated['livraison_ids'] ?? [])
            ->update(['tournee_id' => $tournee->id]);

        return redirect()->route('logistique.tournees.show', $tournee)->with('success', 'Livraisons assignées.');
    }

    public function assignCamion(Request $request, FicheTournee $tournee): RedirectResponse
    {
        $validated = $request->validate([
            'livraison_id' => ['required', 'exists:livraisons,id'],
            'camion_id' => ['required', 'exists:camions,id'],
        ]);

        $livraison = Livraison::where('tournee_id', $tournee->id)->findOrFail($validated['livraison_id']);
        $livraison->update(['camion_id' => $validated['camion_id']]);

        return redirect()->route('logistique.tournees.show', $tournee)->with('success', 'Camion assigné.');
    }

    public function ficheTournee(FicheTournee $tournee): Response
    {
        $tournee->load(['agentLogistique', 'chauffeur', 'livraisons.commande.client', 'livraisons.camion', 'livraisons.chauffeur']);

        $pdf = Pdf::loadView('logistique.tournees.fiche-tournee', compact('tournee'));

        return $pdf->download('fiche-tournee-' . $tournee->id . '.pdf');
    }

    public function destroy(FicheTournee $tournee): RedirectResponse
    {
        DB::transaction(function () use ($tournee) {
            if ($tournee->chauffeur_id) {
                Chauffeur::whereKey($tournee->chauffeur_id)->update(['disponible' => true]);
            }
            $tournee->delete();
        });

        return redirect()->route('logistique.tournees.index')->with('success', 'Tournée supprimée. Les livraisons associées ne sont plus liées à cette tournée.');
    }
}
