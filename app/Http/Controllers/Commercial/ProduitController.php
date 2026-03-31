<?php

namespace App\Http\Controllers\Commercial;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProduitController extends Controller
{
    public function index(Request $request): View
    {
        $query = Produit::orderBy('nom');
        if ($request->filled('q')) {
            $query->where('nom', 'like', '%'.$request->q.'%');
        }
        $produits = $query->paginate(15)->withQueryString();
        return view('commercial.produits.index', compact('produits'));
    }

    public function create(): View
    {
        return view('commercial.produits.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prix_unitaire' => ['required', 'numeric', 'min:0.01'],
        ]);

        Produit::create($validated);

        return redirect()->route('commercial.produits.index')->with('success', 'Produit ajouté.');
    }

    public function edit(Produit $produit): View
    {
        return view('commercial.produits.edit', compact('produit'));
    }

    public function update(Request $request, Produit $produit): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prix_unitaire' => ['required', 'numeric', 'min:0.01'],
        ]);

        $produit->update($validated);

        return redirect()->route('commercial.produits.index')->with('success', 'Produit mis à jour.');
    }
}
