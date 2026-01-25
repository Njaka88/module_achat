@extends('layouts.app')

@section('title', 'Détails du Dépôt : ' . $depot->nom)

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('depots.index') }}">Dépôts</a></li>
                    <li class="breadcrumb-item active">{{ $depot->nom }}</li>
                </ol>
            </nav>
            <h2 class="h3 mb-0 fw-bold">{{ $depot->nom }}</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('depots.edit', $depot->id_depot) }}" class="btn btn-white border shadow-sm">
                <i class="bi bi-pencil me-2"></i>Modifier
            </a>
            <a href="{{ route('depots.index') }}" class="btn btn-white border shadow-sm">
                <i class="bi bi-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase fw-bold mb-3">Informations</h6>
                    <p class="mb-1 text-dark fw-bold">{{ $depot->adresse }}</p>
                    <p class="mb-0 text-muted small">{{ $depot->ville }}</p>
                    <div class="mt-3">
                        @if($depot->principal)
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">Principal</span>
                        @endif
                        <span class="badge {{ $depot->actif ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $depot->actif ? 'text-success' : 'text-danger' }} px-3 py-2 rounded-pill">
                            {{ $depot->actif ? 'Actif' : 'Inactif' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <h6 class="text-muted small text-uppercase fw-bold mb-2">Total Références</h6>
                    <h2 class="mb-0 fw-bold text-primary">{{ $stocks->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <h6 class="text-muted small text-uppercase fw-bold mb-2">Articles en Stock</h6>
                    <h2 class="mb-0 fw-bold text-success">{{ $stocks->sum('quantite') }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-dark">Inventaire du dépôt</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th class="ps-4 border-0 small text-uppercase text-muted">Produit</th>
                            <th class="border-0 small text-uppercase text-muted">Catégorie</th>
                            <th class="text-center border-0 small text-uppercase text-muted">Quantité</th>
                            <th class="text-center border-0 small text-uppercase text-muted">Unité</th>
                            <th class="text-center border-0 small text-uppercase text-muted">État</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stocks as $stock)
                        <tr>
                            <td class="ps-4 py-3 border-0">
                                <div class="fw-bold text-dark">{{ $stock->produit->nom }}</div>
                                <div class="text-muted small">Ref: {{ $stock->id_produit }}</div>
                            </td>
                            <td class="py-3 border-0">
                                <span class="badge bg-light text-dark fw-normal">{{ $stock->produit->categorie->libelle ?? 'N/A' }}</span>
                            </td>
                            <td class="text-center py-3 border-0">
                                <span class="fw-bold {{ $stock->quantite <= 5 ? 'text-danger' : 'text-dark' }}">
                                    {{ number_format($stock->quantite, 0, ',', ' ') }}
                                </span>
                            </td>
                            <td class="text-center py-3 border-0 text-muted">
                                {{ $stock->produit->unite->symbole ?? '' }}
                            </td>
                            <td class="text-center py-3 border-0">
                                @if($stock->quantite <= 0)
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill small">Rupture</span>
                                @elseif($stock->quantite <= 5)
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1 rounded-pill small">Faible</span>
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill small">En stock</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-box fs-1 d-block mb-3 opacity-25"></i>
                                Aucun produit en stock dans ce dépôt.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
