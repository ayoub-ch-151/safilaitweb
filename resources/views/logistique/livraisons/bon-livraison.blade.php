<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Bon de livraison #{{ $livraison->id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .info-section {
            margin-bottom: 15px;
        }
        .info-section p {
            margin: 3px 0;
        }
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f5f5f5;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <div style="margin-bottom: 10px;">@include('partials.pdf-logo')</div>
        <h1>Safilait - Bon de livraison</h1>
        <p>N° {{ $livraison->id }}</p>
    </div>

    <div class="info-section">
        <p><span class="info-label">Date de livraison :</span> {{ $livraison->date_livraison->format('d/m/Y') }}</p>
        <p><span class="info-label">Client :</span> {{ $livraison->commande->client->nomComplet() }}</p>
        @if($livraison->commande->client->adresse)
            <p><span class="info-label">Adresse :</span> {{ $livraison->commande->client->adresse }}</p>
        @endif
        @if($livraison->camion)
            <p><span class="info-label">Camion :</span> {{ $livraison->camion->matricule }}</p>
        @endif
        @if($livraison->chauffeur)
            <p><span class="info-label">Chauffeur :</span> {{ $livraison->chauffeur->nomComplet() }}</p>
        @endif
        @if($livraison->tournee)
            <p><span class="info-label">Tournée :</span> {{ $livraison->tournee->date_tournee->format('d/m/Y') }}</p>
        @endif
    </div>

    <h3>Produits livrés</h3>
    @php
        $total = 0;
    @endphp
    <table>
        <thead>
            <tr>
                <th>Désignation</th>
                <th class="text-right">Quantité</th>
                <th class="text-right">Prix unitaire</th>
                <th class="text-right">Sous-total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($livraison->commande->produits as $p)
                @php
                    $qte = (int) $p->pivot->quantite;
                    $pu = (float) $p->prix_unitaire;
                    $st = $qte * $pu;
                    $total += $st;
                @endphp
                <tr>
                    <td>{{ $p->nom }}</td>
                    <td class="text-right">{{ $p->pivot->quantite }}</td>
                    <td class="text-right">{{ number_format($pu, 2, ',', ' ') }}</td>
                    <td class="text-right">{{ number_format($st, 2, ',', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-right"><strong>Total</strong></td>
                <td class="text-right"><strong>{{ number_format($total, 2, ',', ' ') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Document généré le {{ now()->format('d/m/Y H:i') }} — Safilait</p>
    </div>
</body>
</html>
