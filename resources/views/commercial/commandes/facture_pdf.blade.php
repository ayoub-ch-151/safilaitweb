<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Facture N° {{ $commande->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; margin: 0; padding: 20px; }
        .page { max-width: 700px; margin: 0 auto; }
        h1 { font-size: 18px; margin: 0 0 20px 0; color: #111827; border-bottom: 2px solid #3b82f6; padding-bottom: 8px; }
        .header { margin-bottom: 24px; }
        .company { font-size: 14px; font-weight: bold; color: #1e40af; margin-bottom: 4px; }
        .info-block { margin-bottom: 16px; }
        .info-block p { margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        th, td { border: 1px solid #d1d5db; padding: 8px 10px; text-align: left; }
        th { background: #f3f4f6; font-weight: 600; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; font-size: 12px; background: #eff6ff; }
        .footer { margin-top: 32px; padding-top: 16px; border-top: 1px solid #e5e7eb; font-size: 10px; color: #6b7280; }
        .signature-block { margin-top: 40px; }
        .signature-label { font-size: 10px; color: #6b7280; margin-top: 24px; }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <div style="display: flex; align-items: center; margin-bottom: 8px;">
                @include('partials.pdf-logo')
                <div class="company" style="margin-bottom: 0;">Safilait</div>
            </div>
            <h1>FACTURE CLIENT</h1>
        </div>

        <div class="info-block">
            <p><strong>N° Facture :</strong> {{ $commande->id }}</p>
            <p><strong>Date de commande :</strong> {{ $commande->dateCommandeFormatee() }}</p>
        </div>

        <div class="info-block">
            <p><strong>Client :</strong> {{ $commande->client->nomComplet() }}</p>
            @if($commande->client->telephone)
                <p><strong>Téléphone :</strong> {{ $commande->client->telephone }}</p>
            @endif
            @if($commande->client->adresse)
                <p><strong>Adresse :</strong> {{ $commande->client->adresse }}</p>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th class="text-right">Quantité</th>
                    <th class="text-right">Prix unitaire</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($commande->produits as $produit)
                <tr>
                    <td>{{ $produit->nom }}</td>
                    <td class="text-right">{{ $produit->pivot->quantite }}</td>
                    <td class="text-right">{{ number_format($produit->prix_unitaire, 0, ',', ' ') }} DA</td>
                    <td class="text-right">{{ number_format($produit->prix_unitaire * $produit->pivot->quantite, 0, ',', ' ') }} DA</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p class="text-right total-row">Montant total TTC : {{ number_format($commande->montant_total, 0, ',', ' ') }} DA</p>

        <div class="signature-block">
            <p class="signature-label">Signature client : _________________________</p>
        </div>

        <div class="footer">
            <p>Facture générée le {{ now()->format('d/m/Y à H:i') }} — Safilait</p>
        </div>
    </div>
</body>
</html>
