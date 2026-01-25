@extends('layouts.app')

@section('title', 'Nouvelle Demande d\'Achat')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Nouvelle Demande d'Achat</h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('demandes-achat.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="notes" class="form-label">Notes / Justification</label>
                <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Pourquoi cette demande ?"></textarea>
            </div>

            <h5 class="mb-3">Articles demandés</h5>
            <div class="table-responsive">
                <table class="table table-bordered" id="products-table">
                    <thead>
                        <tr>
                            <th style="width: 60%">Produit</th>
                            <th style="width: 30%">Quantité</th>
                            <th style="width: 10%">Action</th>
                        </tr>
                    </thead>
                    <tbody id="product-items">
                        <tr>
                            <td>
                                <select name="produits[0][id_produit]" class="form-select select2" required>
                                    <option value="">Sélectionner un produit</option>
                                    @foreach($produits as $produit)
                                        <option value="{{ $produit->id_produit }}">{{ $produit->nom }} (Stock: {{ $produit->stock_calcule }})</option>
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
                <button type="submit" class="btn btn-primary">Soumettre la demande</button>
                <a href="{{ route('demandes-achat.index') }}" class="btn btn-secondary">Annuler</a>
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
        
        // Reset values and update names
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
