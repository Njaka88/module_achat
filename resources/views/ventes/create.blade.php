<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sélection des Produits</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1 class="pulse">Sélection des Produits à Vendre</h1>

        @if(session('success'))
            <div class="alert alert-success">
                <span class="checkmark"></span>{{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <span class="cross"></span>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <h2>Produits Disponibles</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Catégorie</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produits as $produit)
                    <tr>
                        <td>{{ $produit->nom }}</td>
                        <td>{{ number_format($produit->prix_actuel, 2) }} €</td>
                        <td>{{ $produit->stock_actuel }}</td>
                        <td>{{ $produit->categorie->libelle }}</td>
                        <td>
                            <form action="{{ route('ventes.addToCart') }}" method="POST" style="display: flex; gap: 10px;">
                                @csrf
                                <input type="hidden" name="id_produit" value="{{ $produit->id_produit }}">
                                <input type="number" name="quantite" min="1" max="{{ $produit->stock_actuel }}" required style="width: 80px;">
                                <button type="submit" class="btn btn-success">Ajouter</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Panier</h2>
            @if(empty($cart))
                <p>Panier vide.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prix</th>
                            <th>Quantité</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart as $id => $item)
                        <tr>
                            <td>{{ $item['nom'] }}</td>
                            <td>{{ number_format($item['prix'], 2) }} €</td>
                            <td>{{ $item['quantite'] }}</td>
                            <td>{{ number_format($item['prix'] * $item['quantite'], 2) }} €</td>
                            <td>
                                <form action="{{ route('ventes.removeFromCart', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Retirer</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="cart-total">
                    <strong>Total: {{ number_format($total, 2) }} €</strong>
                </div>

                <form action="{{ route('ventes.store') }}" method="POST" style="margin-top: 20px;">
                    @csrf
                    <div class="form-group">
                        <label for="id_client">ID Client:</label>
                        <input type="number" name="id_client" required>
                    </div>
                    <div class="form-group">
                        <label for="mode_paiement">Mode de Paiement:</label>
                        <select name="mode_paiement" required>
                            <option value="cash">Cash</option>
                            <option value="mobile_money">Mobile Money</option>
                            <option value="carte">Carte</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-glow">Confirmer la Vente</button>
                </form>
            @endif
        </div>

        <a href="{{ route('produits.index') }}" class="btn btn-primary">Retour aux Produits</a>
    </div>
</body>
</html>
