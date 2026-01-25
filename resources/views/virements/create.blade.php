@extends('layouts.app')

@section('title', 'Nouveau Virement de Stock')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Nouveau Virement de Stock</h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('virements.store') }}" method="POST">
            @csrf
            <div class="row mb-4">
                <div class="col-md-5">
                    <label for="id_depot_depart" class="form-label">Dépôt de Départ</label>
                    <select name="id_depot_depart" id="id_depot_depart" class="form-select" required>
                        <option value="">Sélectionner le dépôt source</option>
                        @foreach($depots as $depot)
                            <option value="{{ $depot->id_depot }}">{{ $depot->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 text-center d-flex align-items-end justify-content-center pb-2">
                    <i class="bi bi-arrow-right h3"></i>
                </div>
                <div class="col-md-5">
                    <label for="id_depot_arrivee" class="form-label">Dépôt d'Arrivée</label>
                    <select name="id_depot_arrivee" id="id_depot_arrivee" class="form-select" required>
                        <option value="">Sélectionner le dépôt cible</option>
                        @foreach($depots as $depot)
                            <option value="{{ $depot->id_depot }}">{{ $depot->nom }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label for="notes" class="form-label">Notes / Raison du transfert</label>
                <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
            </div>

            <h5 class="mb-3">Articles à transférer</h5>
            <div class="table-responsive">
                <table class="table table-bordered" id="products-table">
                    <thead>
                        <tr>
                            <th style="width: 70%">Produit</th>
                            <th style="width: 20%">Quantité</th>
                            <th style="width: 10%">Action</th>
                        </tr>
                    </thead>
                    <tbody id="product-items">
                        <tr>
                            <td>
                                <select name="produits[0][id_produit]" class="form-select" required>
                                    <option value="">Sélectionner un produit</option>
                                    @foreach($produits as $produit)
                                        <option value="{{ $produit->id_produit }}">{{ $produit->nom }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="produits[0][quantite]" class="form-control" step="0.01" min="0.01" required>
                            </td>
                            <td>
                                <button type="button" class="btn btn-outline-danger btn-sm remove-row" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button type="button" class="btn btn-outline-success btn-sm mb-4" id="add-product">
                <i class="bi bi-plus-circle"></i> Ajouter un article
            </button>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Créer le Virement</button>
                <a href="{{ route('virements.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let productIndex = 1;
    document.getElementById('add-product').addEventListener('click', function() {
        const tbody = document.getElementById('product-items');
        const firstRow = tbody.querySelector('tr');
        const newRow = firstRow.cloneNode(true);
        
        const select = newRow.querySelector('select');
        select.name = `produits[${productIndex}][id_produit]`;
        select.value = '';
        
        const input = newRow.querySelector('input');
        input.name = `produits[${productIndex}][quantite]`;
        input.value = '';
        
        const removeBtn = newRow.querySelector('.remove-row');
        removeBtn.disabled = false;
        
        tbody.appendChild(newRow);
        productIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target && e.target.closest('.remove-row')) {
            const row = e.target.closest('tr');
            if (document.querySelectorAll('#product-items tr').length > 1) {
                row.remove();
            }
        }
    });
</script>
@endsection
