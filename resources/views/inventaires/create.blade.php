@extends('layouts.app')

@section('title', 'Nouvel Inventaire')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('inventaires.index') }}">Inventaires</a></li>
                    <li class="breadcrumb-item active">Nouveau</li>
                </ol>
            </nav>
            <h2 class="h3 mb-0 fw-bold">Démarrer un Inventaire</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('inventaires.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="id_depot" class="form-label fw-bold">Dépôt à inventorier <span class="text-danger">*</span></label>
                                <select class="form-select @error('id_depot') is-invalid @enderror" id="id_depot" name="id_depot" required>
                                    <option value="">Sélectionner un dépôt...</option>
                                    @foreach($depots as $depot)
                                        <option value="{{ $depot->id_depot }}" {{ old('id_depot') == $depot->id_depot ? 'selected' : '' }}>
                                            {{ $depot->nom }} {{ $depot->principal ? '(Principal)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_depot')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="date_inventaire" class="form-label fw-bold">Date de l'inventaire <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('date_inventaire') is-invalid @enderror" id="date_inventaire" name="date_inventaire" value="{{ old('date_inventaire', date('Y-m-d')) }}" required>
                                @error('date_inventaire')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-4">
                                <label for="notes" class="form-label fw-bold">Notes / Observations</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Ex: Inventaire de fin d'année, vérification périodique...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="alert alert-info border-0 shadow-sm mb-4">
                            <div class="d-flex">
                                <div class="me-3">
                                    <i class="bi bi-info-circle-fill fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Comment ça marche ?</h6>
                                    <p class="small mb-0">En créant cet inventaire, le système va geler les stocks théoriques actuels pour ce dépôt. Vous pourrez ensuite saisir les quantités réellement comptées pour chaque produit.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="bi bi-play-fill me-2"></i>Démarrer la session
                            </button>
                            <a href="{{ route('inventaires.index') }}" class="btn btn-white border px-4">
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
                    <h5 class="fw-bold mb-3 small text-uppercase text-muted">Conseils</h5>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-3 d-flex">
                            <i class="bi bi-1-circle text-primary me-2"></i>
                            <span>Assurez-vous qu'aucune vente ou livraison n'est en cours pour ce dépôt pendant l'inventaire.</span>
                        </li>
                        <li class="mb-3 d-flex">
                            <i class="bi bi-2-circle text-primary me-2"></i>
                            <span>Préparez vos feuilles de comptage par emplacement si nécessaire.</span>
                        </li>
                        <li class="d-flex">
                            <i class="bi bi-3-circle text-primary me-2"></i>
                            <span>Une fois démarré, l'inventaire restera en mode "Brouillon" jusqu'à votre validation finale.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
