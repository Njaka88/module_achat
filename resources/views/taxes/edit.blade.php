@extends('layouts.app')

@section('title', 'Modifier la Taxe')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Modifier la Taxe : {{ $taxe->nom }}</h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('taxes.update', $taxe->id_taxe) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nom" class="form-label">Nom de la Taxe</label>
                <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom', $taxe->nom) }}" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="taux" class="form-label">Taux (%)</label>
                <div class="input-group">
                    <input type="number" step="0.01" class="form-control @error('taux') is-invalid @enderror" id="taux" name="taux" value="{{ old('taux', $taxe->taux) }}" required>
                    <span class="input-group-text">%</span>
                </div>
                @error('taux')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="actif" class="form-label">Statut</label>
                <select class="form-select" id="actif" name="actif">
                    <option value="1" {{ old('actif', $taxe->actif) == 1 ? 'selected' : '' }}>Actif</option>
                    <option value="0" {{ old('actif', $taxe->actif) == 0 ? 'selected' : '' }}>Inactif</option>
                </select>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('taxes.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
