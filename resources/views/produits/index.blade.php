<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1 class="float">Liste des Produits</h1>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Catégorie</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produits as $produit)
                    <tr>
                        <td>{{ $produit->nom }}</td>
                        <td>{{ number_format($produit->prix_actuel, 2) }} €</td>
                        <td>{{ $produit->stock_actuel }}</td>
                        <td>{{ $produit->categorie->libelle }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <a href="{{ route('ventes.create') }}" class="btn btn-primary">Faire une vente</a>
        </div>
    </div>
</body>
</html>
