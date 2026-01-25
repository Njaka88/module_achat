@extends('layouts.app')

@section('title', 'Gestion des Dépôts')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 mb-0 fw-bold text-dark">Dépôts</h2>
            <p class="text-muted mb-0">Gérez vos emplacements de stockage et points de vente.</p>
        </div>
        <a href="{{ route('depots.create') }}" class="btn btn-primary shadow-sm px-4">
            <i class="bi bi-plus-lg me-2"></i>Nouveau Dépôt
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="row">
        @foreach($depots as $depot)
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary">
                            <i class="bi bi-geo-alt-fill fs-4"></i>
                        </div>
                        <div class="text-end">
                            @if($depot->principal)
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-1 d-block">Principal</span>
                            @endif
                            <span class="badge {{ $depot->actif ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $depot->actif ? 'text-success' : 'text-danger' }} px-3 py-2 rounded-pill fw-bold">
                                {{ $depot->actif ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                    </div>
                    
                    <h5 class="card-title fw-bold text-dark mb-1">{{ $depot->nom }}</h5>
                    <p class="text-muted small mb-4">
                        <i class="bi bi-map me-1"></i> {{ $depot->adresse ?: 'Pas d\'adresse' }}<br>
                        <i class="bi bi-building me-1"></i> {{ $depot->ville ?: '-' }}
                    </p>

                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                        <div class="text-muted small">
                            <span class="fw-bold text-dark">{{ $depot->stock_depots_count }}</span> références en stock
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light bg-opacity-50 border-0 p-0">
                    <div class="btn-group w-100">
                        <a href="{{ route('depots.show', $depot->id_depot) }}" class="btn btn-white border-0 py-3 fw-bold text-primary">
                            <i class="bi bi-box-seam me-2"></i>Voir Stock
                        </a>
                        <a href="{{ route('depots.edit', $depot->id_depot) }}" class="btn btn-white border-0 py-3 fw-bold text-dark border-start">
                            <i class="bi bi-pencil me-2"></i>Modifier
                        </a>
                        <form action="{{ route('depots.destroy', $depot->id_depot) }}" method="POST" class="d-inline border-start w-50" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce dépôt ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-white border-0 py-3 fw-bold text-danger w-100">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
