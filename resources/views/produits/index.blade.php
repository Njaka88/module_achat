@extends('layouts.app')

@section('title', 'Liste des Produits')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold text-dark mb-1">Catalogue Produits</h2>
        <p class="text-muted small">Consultez et gérez votre inventaire de produits</p>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="{{ route('ventes.create') }}" class="btn btn-success shadow-sm px-4">
            <i class="bi bi-cart-plus me-2"></i> Faire une vente
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light bg-opacity-50">
                    <tr>
                        <th class="ps-4 border-0 small text-uppercase text-muted">Produit</th>
                        <th class="border-0 small text-uppercase text-muted">Catégorie</th>
                        <th class="text-end border-0 small text-uppercase text-muted">Prix de Revient</th>
                        <th class="text-end border-0 small text-uppercase text-muted">Prix de Vente</th>
                        <th class="text-center border-0 small text-uppercase text-muted">Stock</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produits as $produit)
                    <tr>
                        <td class="ps-4 py-3 border-0">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    @if($produit->image)
                                        <img src="{{ asset($produit->image) }}" alt="{{ $produit->nom }}" class="rounded shadow-sm" style="width: 48px; height: 48px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                            <i class="bi bi-image text-muted fs-4"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="ms-3">
                                    <div class="fw-bold text-dark">{{ $produit->nom }}</div>
                                    <div class="text-muted small">ID: #{{ $produit->id_produit }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 border-0">
                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill">
                                {{ $produit->categorie->libelle ?? '-' }}
                            </span>
                        </td>
                        <td class="text-end py-3 border-0 text-muted">
                            {{ number_format($produit->prix_revient, 0, ',', ' ') }} Ar
                        </td>
                        <td class="text-end py-3 border-0 fw-bold text-dark">
                            {{ number_format($produit->prix_vente, 0, ',', ' ') }} Ar
                        </td>
                        <td class="text-center py-3 border-0">
                            @if($produit->stock_actuel <= 5)
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-bold">
                                    {{ $produit->stock_actuel }} (Critique)
                                </span>
                            @else
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">
                                    {{ $produit->stock_actuel }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 border-0 text-muted">
                            <i class="bi bi-box-seam display-4 mb-3 d-block"></i>
                            Aucun produit disponible
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($produits instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="card-footer bg-white border-0 py-3">
        {{ $produits->links() }}
    </div>
    @endif
</div>
@endsection