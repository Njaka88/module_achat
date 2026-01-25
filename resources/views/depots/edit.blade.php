@extends('layouts.app')

@section('title', 'Modifier le Dépôt')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('depots.index') }}">Dépôts</a></li>
                    <li class="breadcrumb-item active">Modifier</li>
                </ol>
            </nav>
            <h2 class="h3 mb-0 fw-bold">Modifier le Dépôt</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('depots.update', $depot->id_depot) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="nom" class="form-label fw-bold">Nom du Dépôt <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom', $depot->nom) }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-8 mb-3">
                                <label for="adresse" class="form-label fw-bold">Adresse</label>
                                <input type="text" class="form-control @error('adresse') is-invalid @enderror" id="adresse" name="adresse" value="{{ old('adresse', $depot->adresse) }}">
                                @error('adresse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="ville" class="form-label fw-bold">Ville</label>
                                <input type="text" class="form-control @error('ville') is-invalid @enderror" id="ville" name="ville" value="{{ old('ville', $depot->ville) }}">
                                @error('ville')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="actif" class="form-label fw-bold">Statut</label>
                                <select class="form-select" id="actif" name="actif">
                                    <option value="1" {{ old('actif', $depot->actif) == 1 ? 'selected' : '' }}>Actif</option>
                                    <option value="0" {{ old('actif', $depot->actif) == 0 ? 'selected' : '' }}>Inactif</option>
                                </select>
                            </div>

                            <div class="col-12 mb-4">
                                <div class="form-check form-switch mt-2">
                                    <input type="hidden" name="principal" value="0">
                                    <input type="checkbox" class="form-check-input" id="principal" name="principal" value="1" {{ old('principal', $depot->principal) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="principal">Définir comme dépôt principal</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="bi bi-check-lg me-2"></i>Mettre à jour
                            </button>
                            <a href="{{ route('depots.index') }}" class="btn btn-white border px-4">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
