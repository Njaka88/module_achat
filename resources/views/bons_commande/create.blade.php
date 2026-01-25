@extends('layouts.app')

@section('title', 'Nouveau Bon de Commande')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Nouveau Bon de Commande</h1>
    @if($da)
        <span class="badge bg-info">Issu de la DA: {{ $da->reference }}</span>
    @endif
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('bons-commande.store') }}" method="POST">
            @csrf
            @if($da)
                <input type="hidden" name="id_da" value="{{ $da->id_da }}">
            @endif

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="id_fournisseur" class="form-label">Fournisseur</label>
                    <select name="id_fournisseur" id="id_fournisseur" class="form-select" required>
                        <option value="">Sélectionner un fournisseur</option>
                        @foreach($fournisseurs as $fournisseur)
                            <option value="{{ $fournisseur->id_fournisseur }}">{{ $fournisseur->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" id="notes" class="form-control" rows="1"></textarea>
                </div>
            </div>

            <h5 class="mb-3">Articles à commander</h5>
            <div class="table-responsive">
                <table class="table table-bordered" id="products-table">
                    <thead>
                        <tr>
                            <th style="width: 45%">Produit</th>
                            <th style="width: 20%">Quantité</th>
                            <th style="width: 20%">Prix Unitaire HT</th>
                            <th style="width: 10%">Total HT</th>
                            <th style="width: 5%"></th>
                        </tr>
                    </thead>
                    <tbody id="product-items">
                        @if($da)
                            @foreach($da->details as $index => $detail)
                            <tr>
                                <td>
                                    <select name="produits[{{ $index }}][id_produit]" class="form-select" required>
                                        @foreach($produits as $produit)
                                            <option value="{{ $produit->id_produit }}" {{ $produit->id_produit == $detail->id_produit ? 'selected' : '' }}>
                                                {{ $produit->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="produits[{{ $index }}][quantite]" class="form-control qty-input" step="0.01" min="0.01" value="{{ $detail->quantite }}" required>
                                </td>
                                <td>
                                    <input type="number" name="produits[{{ $index }}][prix_unitaire]" class="form-control price-input" step="0.01" min="0" required>
                                </td>
                                <td class="line-total text-end">0.00 Ar</td>
                                <td>
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-row">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        @else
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
                                    <input type="number" name="produits[0][quantite]" class="form-control qty-input" step="0.01" min="0.01" required>
                                </td>
                                <td>
                                    <input type="number" name="produits[0][prix_unitaire]" class="form-control price-input" step="0.01" min="0" required>
                                </td>
                                <td class="line-total text-end">0.00 Ar</td>
                                <td>
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-row" disabled>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total HT Global</th>
                            <th id="grand-total" class="text-end">0.00 Ar</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <button type="button" class="btn btn-outline-success btn-sm mb-4" id="add-product">
                <i class="bi bi-plus-circle"></i> Ajouter un article
            </button>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Créer le Bon de Commande</button>
                <a href="{{ route('bons-commande.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let productIndex = {{ $da ? count($da->details) : 1 }};

    function calculateTotals() {
        let grandTotal = 0;
        document.querySelectorAll('#product-items tr').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const total = qty * price;
            row.querySelector('.line-total').textContent = total.toLocaleString('fr-FR', { minimumFractionDigits: 2 }) + ' Ar';
            grandTotal += total;
        });
        document.getElementById('grand-total').textContent = grandTotal.toLocaleString('fr-FR', { minimumFractionDigits: 2 }) + ' Ar';
    }

    document.getElementById('add-product').addEventListener('click', function() {
        const tbody = document.getElementById('product-items');
        const firstRow = tbody.querySelector('tr');
        const newRow = firstRow.cloneNode(true);
        
        const select = newRow.querySelector('select');
        select.name = `produits[${productIndex}][id_produit]`;
        select.value = '';
        
        const inputs = newRow.querySelectorAll('input');
        inputs.forEach(input => {
            input.value = '';
            if (input.name.includes('quantite')) input.name = `produits[${productIndex}][quantite]`;
            if (input.name.includes('prix_unitaire')) input.name = `produits[${productIndex}][prix_unitaire]`;
        });
        
        newRow.querySelector('.line-total').textContent = '0.00 Ar';
        newRow.querySelector('.remove-row').disabled = false;
        
        tbody.appendChild(newRow);
        productIndex++;
    });

    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('qty-input') || e.target.classList.contains('price-input')) {
            calculateTotals();
        }
    });

    document.addEventListener('click', function(e) {
        if (e.target && e.target.closest('.remove-row')) {
            const row = e.target.closest('tr');
            if (document.querySelectorAll('#product-items tr').length > 1) {
                row.remove();
                calculateTotals();
            }
        }
    });

    // Initial calculation
    calculateTotals();
</script>
@endsection
