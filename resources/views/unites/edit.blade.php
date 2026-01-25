@extends('layouts.app')

@section('title', 'Modifier l\'Unité')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Modifier l'Unité : {{ $uniteMesure->libelle }}</h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('unites.update', $uniteMesure->id_unite) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="libelle" class="form-label">Libellé</label>
                <input type="text" class="form-control @error('libelle') is-invalid @enderror" id="libelle" name="libelle" value="{{ old('libelle', $uniteMesure->libelle) }}" required>
                @error('libelle')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="symbole" class="form-label">Symbole</label>
                <input type="text" class="form-control @error('symbole') is-invalid @enderror" id="symbole" name="symbole" value="{{ old('symbole', $uniteMesure->symbole) }}" required>
                @error('symbole')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('unites.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
