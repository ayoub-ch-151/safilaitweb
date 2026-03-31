<?php

namespace App\Http\Controllers\Logistique;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreChauffeurRequest;
use App\Http\Requests\UpdateChauffeurRequest;
use App\Models\Chauffeur;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;

class ChauffeurController extends Controller
{
    public function index(\Illuminate\Http\Request $request): View
    {
        $query = Chauffeur::query()->orderBy('nom')->orderBy('prenom');

        if ($request->filled('disponible')) {
            $query->where('disponible', (bool) (int) $request->disponible);
        }

        if ($request->filled('q')) {
            $needle = trim((string) $request->q);
            $query->where(function ($qq) use ($needle) {
                $qq->where('nom', 'like', '%' . $needle . '%')
                    ->orWhere('prenom', 'like', '%' . $needle . '%');
            });
        }

        $chauffeurs = $query->paginate(15)->withQueryString();

        return view('logistique.chauffeurs.index', compact('chauffeurs'));
    }

    public function create(): View
    {
        return view('logistique.chauffeurs.create');
    }

    public function store(StoreChauffeurRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['disponible'] = (bool) $request->boolean('disponible');

        $validated['password'] = Hash::make($validated['password']);
        Chauffeur::create($validated);

        return redirect()->route('logistique.chauffeurs.index')->with('success', 'Chauffeur créé.');
    }

    public function edit(Chauffeur $chauffeur): View
    {
        return view('logistique.chauffeurs.edit', compact('chauffeur'));
    }

    public function update(UpdateChauffeurRequest $request, Chauffeur $chauffeur): RedirectResponse
    {
        $validated = $request->validated();
        $validated['disponible'] = (bool) $request->boolean('disponible');

        // Password is optional on edit: only update when provided.
        if (array_key_exists('password', $validated) && $validated['password'] !== null) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $chauffeur->update($validated);

        return redirect()->route('logistique.chauffeurs.index')->with('success', 'Chauffeur mis à jour.');
    }

    public function destroy(Chauffeur $chauffeur): RedirectResponse
    {
        $chauffeur->delete();

        return redirect()->route('logistique.chauffeurs.index')->with('success', 'Chauffeur supprimé.');
    }
}
