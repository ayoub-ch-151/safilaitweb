<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Facture #{{ $commande->id }}</title>
    <style>
        body { font-family: sans-serif; max-width: 700px; margin: 2rem auto; padding: 1rem; }
        .actions { margin-bottom: 1.5rem; display: flex; gap: 0.75rem; flex-wrap: wrap; }
        .btn { display: inline-block; padding: 0.5rem 1rem; border-radius: 0.375rem; text-decoration: none; font-weight: 500; font-size: 0.875rem; }
        .btn-primary { background: #2563eb; color: white; border: none; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; }
        .btn-secondary:hover { background: #e5e7eb; }
        @media print { .actions { display: none !important; } }
        table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        .text-right { text-align: right; }
        h1 { font-size: 1.25rem; }
        .mt-2 { margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('commercial.commandes.facture.pdf', $commande) }}" class="btn btn-primary">Télécharger PDF</a>
        <a href="{{ route('commercial.commandes.show', $commande) }}" class="btn btn-secondary">Retour à la commande</a>
    </div>

    <h1>Facture client N° {{ $commande->id }}</h1>
    <p><strong>Date de commande :</strong> {{ $commande->dateCommandeFormatee() }}</p>
    <p><strong>Client :</strong> {{ $commande->client->nomComplet() }}</p>
    @if($commande->client->adresse)<p><strong>Adresse :</strong> {{ $commande->client->adresse }}</p>@endif
    @if($commande->client->telephone)<p><strong>Tél :</strong> {{ $commande->client->telephone }}</p>@endif

    <table>
        <thead>
            <tr><th>Désignation</th><th class="text-right">Quantité</th><th class="text-right">Prix unitaire</th><th class="text-right">Total</th></tr>
        </thead>
        <tbody>
            @foreach($commande->produits as $p)
                <tr>
                    <td>{{ $p->nom }}</td>
                    <td class="text-right">{{ $p->pivot->quantite }}</td>
                <td class="text-right">{{ number_format($p->prix_unitaire, 0, ',', ' ') }} DA</td>
                <td class="text-right">{{ number_format($p->prix_unitaire * $p->pivot->quantite, 0, ',', ' ') }} DA</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p class="mt-2 text-right"><strong>Montant total TTC : {{ number_format($commande->montant_total, 0, ',', ' ') }} F</strong></p>
    <p class="mt-2 text-sm text-slate-500">Facture générée le {{ now()->format('d/m/Y H:i') }} — Safilait</p>
</body>
</html>
