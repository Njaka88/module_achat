@extends('layouts.app')

@section('title', 'Créer un Dépôt')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('depots.index') }}">Dépôts</a></li>
                    <li class="breadcrumb-item active">Nouveau</li>
                </ol>
            </nav>
            <h2 class="h3 mb-0 fw-bold">Nouveau Dépôt</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('depots.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="nom" class="form-label fw-bold">Nom du Dépôt <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom') }}" required placeholder="Ex: Entrepôt Central">
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-8 mb-3">
                                <label for="adresse" class="form-label fw-bold">Adresse</label>
                                <input type="text" class="form-control @error('adresse') is-invalid @enderror" id="adresse" name="adresse" value="{{ old('adresse') }}" placeholder="Ex: Rue 123, Zone Industrielle">
                                @error('adresse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="ville" class="form-label fw-bold">Ville</label>
                                <input type="text" class="form-control @error('ville') is-invalid @enderror" id="ville" name="ville" value="{{ old('ville') }}" placeholder="Ex: Antananarivo">
                                @error('ville')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-4">
                                <div class="form-check form-switch mt-2">
                                    <input type="hidden" name="principal" value="0">
                                    <input type="checkbox" class="form-check-input" id="principal" name="principal" value="1" {{ old('principal') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="principal">Définir comme dépôt principal</label>
                                </div>
                                <div class="form-text">Un seul dépôt peut être défini comme principal. Il sera utilisé par défaut pour les stocks.</div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="bi bi-check-lg me-2"></i>Enregistrer
                            </button>
                            <a href="{{ route('depots.index') }}" class="btn btn-white border px-4">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-light bg-opacity-50">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3 small text-uppercase text-muted">Aide</h5>
                    <div class="d-flex mb-3">
                        <div class="me-3 text-primary">
                            <i class="bi bi-info-circle fs-5"></i>
                        </div>
                        <div>
                            <p class="small mb-0">Le <strong>Dépôt Principal</strong> est celui vers lequel les livraisons sont dirigées par défaut si aucun autre n'est spécifié.</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="me-3 text-primary">
                            <i class="bi bi-geo-alt fs-5"></i>
                        </div>
                        <div>
                            <p class="small mb-0">L'adresse et la ville permettent de localiser plus facilement vos différents points de stockage.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
