<?php

namespace App\Http\Controllers\Logistique;

use App\Http\Controllers\Controller;
use App\Models\Camion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CamionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Camion::query()->orderBy('matricule');
        if ($request->filled('etat')) {
            $etats = ['disponible', 'en_utilisation', 'en_maintenance'];
            if (in_array($request->etat, $etats, true)) {
                $query->where('etat', $request->etat);
            }
        }
        if ($request->filled('q')) {
            $needle = trim((string) $request->q);
            $query->where('matricule', 'like', '%' . $needle . '%');
        }
        $camions = $query->paginate(15)->withQueryString();
        return view('logistique.camions.index', compact('camions'));
    }

    public function create(): View
    {
        return view('logistique.camions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'matricule' => ['required', 'string', 'max:50', 'unique:camions,matricule'],
            'capacite' => ['nullable', 'numeric', 'min:0'],
            'etat' => ['required', 'in:disponible,en_utilisation,en_maintenance'],
        ]);
        Camion::create($validated);
        return redirect()->route('logistique.camions.index')->with('success', 'Camion ajouté.');
    }

    public function edit(Camion $camion): View
    {
        return view('logistique.camions.edit', compact('camion'));
    }

    public function update(Request $request, Camion $camion): RedirectResponse
    {
        $validated = $request->validate([
            'matricule' => ['required', 'string', 'max:50', 'unique:camions,matricule,' . $camion->id],
            'capacite' => ['nullable', 'numeric', 'min:0'],
            'etat' => ['required', 'in:disponible,en_utilisation,en_maintenance'],
        ]);
        $camion->update($validated);
        return redirect()->route('logistique.camions.index')->with('success', 'Camion mis à jour.');
    }
}
