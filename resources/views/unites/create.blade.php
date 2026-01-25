@extends('layouts.app')

@section('title', 'Créer une Unité')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Créer une Unité de Mesure</h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('unites.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="libelle" class="form-label">Libellé</label>
                <input type="text" class="form-control @error('libelle') is-invalid @enderror" id="libelle" name="libelle" value="{{ old('libelle') }}" required placeholder="ex: Kilogramme">
                @error('libelle')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="symbole" class="form-label">Symbole</label>
                <input type="text" class="form-control @error('symbole') is-invalid @enderror" id="symbole" name="symbole" value="{{ old('symbole') }}" required placeholder="ex: kg">
                @error('symbole')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('unites.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
