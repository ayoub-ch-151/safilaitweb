<?php

namespace App\Http\Controllers\Commercial;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $query = Client::orderBy('nom');

        if ($request->filled('q')) {
            $term = '%' . $request->q . '%';
            $query->where(function ($q) use ($term) {
                $q->where('nom', 'like', $term)
                  ->orWhere('prenom', 'like', $term)
                  ->orWhere('email', 'like', $term)
                  ->orWhere('telephone', 'like', $term);
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'approuve') {
                $query->where('approuve', true);
            } elseif ($request->status === 'attente') {
                $query->where('approuve', false);
            } elseif ($request->status === 'bloque') {
                $query->where('bloque', true);
            }
        }

        $clients = $query->paginate(15)->withQueryString();
        return view('commercial.clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('commercial.clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:clients,email'],
            'password' => ['required', 'string', 'min:6'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'adresse' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ]);
        $validated['password'] = Hash::make($validated['password']);
        $validated['approuve'] = false;
        Client::create($validated);
        return redirect()->route('commercial.clients.index')->with('success', 'Client créé.');
    }

    public function show(Client $client): View
    {
        return view('commercial.clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        return view('commercial.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:clients,email,' . $client->id],
            'password' => ['nullable', 'string', 'min:6'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'adresse' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'bloque' => ['nullable', 'boolean'],
        ]);

        $validated['bloque'] = (bool) ($validated['bloque'] ?? false);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $client->update($validated);
        return redirect()->route('commercial.clients.index')->with('success', 'Client mis à jour.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $client->delete();
        return redirect()->route('commercial.clients.index')->with('success', 'Client supprimé.');
    }

    public function approve(Client $client): RedirectResponse
    {
        if ($client->bloque) {
            return redirect()->back()->with('error', 'Impossible d\'approuver un client bloqué.');
        }
        $client->update(['approuve' => true]);
        return redirect()->back()->with('success', 'Client approuvé.');
    }
}
