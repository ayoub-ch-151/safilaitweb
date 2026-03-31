<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Fiche tournée {{ $tournee->date_tournee->format('d/m/Y') }}</title>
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
            width: 140px;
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
        <h1>Safilait - Fiche de tournée</h1>
        <p>{{ $tournee->date_tournee->format('d/m/Y') }}</p>
    </div>

    <div class="info-section">
        <p><span class="info-label">Agent logistique :</span> {{ $tournee->agentLogistique->nomComplet() }}</p>
        @if($tournee->chauffeur)
            <p><span class="info-label">Chauffeur :</span> {{ $tournee->chauffeur->nomComplet() }}</p>
        @endif
        <p><span class="info-label">Nombre de livraisons :</span> {{ $tournee->livraisons->count() }}</p>
    </div>

    <h3>Livraisons de la tournée</h3>
    <table>
        <thead>
            <tr>
                <th>N° Livraison</th>
                <th>Client</th>
                <th>Adresse</th>
                <th>Camion</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tournee->livraisons as $liv)
                <tr>
                    <td>#{{ $liv->id }}</td>
                    <td>{{ $liv->commande->client->nomComplet() }}</td>
                    <td>{{ $liv->commande->client->adresse ?? '—' }}</td>
                    <td>{{ $liv->camion?->matricule ?? '—' }}</td>
                    <td>
                        @if($liv->statut === 'planifiee')
                            Planifiée
                        @elseif($liv->statut === 'en_cours')
                            En cours
                        @else
                            Livrée
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Document généré le {{ now()->format('d/m/Y H:i') }} — Safilait</p>
    </div>
</body>
</html>
