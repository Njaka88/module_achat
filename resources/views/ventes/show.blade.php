<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket de Vente</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <div class="ticket">
            <h1 class="gradient-text">Ticket de Vente #{{ $ticket->id_ticket }}</h1>
            <div class="ticket-info">
                <div class="ticket-item">
                    <strong>Client:</strong> {{ $ticket->client->nom }} {{ $ticket->client->prenom }}
                </div>
                <div class="ticket-item">
                    <strong>Date:</strong> {{ $ticket->date_vente->format('d/m/Y H:i') }}
                </div>
                <div class="ticket-item">
                    <strong>Mode de Paiement:</strong> {{ ucfirst($ticket->mode_paiement) }}
                </div>
            </div>

            <h2>Détails des Produits</h2>
            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Prix Unitaire</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ticket->detailsVentes as $detail)
                    <tr>
                        <td>{{ $detail->produit->nom }}</td>
                        <td>{{ $detail->quantite }}</td>
                        <td>{{ number_format($detail->prix_unitaire, 2) }} €</td>
                        <td>{{ number_format($detail->total_ligne, 2) }} €</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="cart-total">
                <strong>Total: {{ number_format($ticket->total, 2) }} €</strong>
            </div>
        </div>

        <a href="{{ route('produits.index') }}" class="btn btn-primary">Retour aux Produits</a>
        <a href="{{ route('ventes.create') }}" class="btn btn-success">Nouvelle Vente</a>
    </div>
</body>
</html>
