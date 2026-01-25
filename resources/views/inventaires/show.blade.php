@extends('layouts.app')

@section('title', 'Détails Inventaire')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('inventaires.index') }}">Inventaires</a></li>
                    <li class="breadcrumb-item active">{{ $inventaire->reference }}</li>
                </ol>
            </nav>
            <h2 class="h3 mb-0 fw-bold">Session d'Inventaire : {{ $inventaire->reference }}</h2>
        </div>
        <div class="d-flex gap-2">
            @if($inventaire->statut == 'brouillon')
                <form action="{{ route('inventaires.valider', $inventaire->id_inventaire) }}" method="POST" id="form-valider">
                    @csrf
                    <button type="button" class="btn btn-success shadow-sm" onclick="confirmValidation()">
                        <i class="bi bi-check-circle me-2"></i>Valider l'Inventaire
                    </button>
                </form>
            @endif
            <a href="{{ route('inventaires.index') }}" class="btn btn-white border shadow-sm">
                <i class="bi bi-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small text-uppercase mb-1 fw-bold">Dépôt</p>
                    <h5 class="mb-0">{{ $inventaire->depot->nom }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small text-uppercase mb-1 fw-bold">Date</p>
                    <h5 class="mb-0">{{ \Carbon\Carbon::parse($inventaire->date_inventaire)->format('d/m/Y') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small text-uppercase mb-1 fw-bold">Statut</p>
                    <h5 class="mb-0">
                        @if($inventaire->statut == 'valide')
                            <span class="text-success"><i class="bi bi-check-circle-fill me-2"></i>Validé</span>
                        @elseif($inventaire->statut == 'annule')
                            <span class="text-danger"><i class="bi bi-x-circle-fill me-2"></i>Annulé</span>
                        @else
                            <span class="text-secondary"><i class="bi bi-clock-fill me-2"></i>Brouillon</span>
                        @endif
                    </h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted small text-uppercase mb-1 fw-bold">Écarts Identifiés</p>
                    @php
                        $ecartsCount = $inventaire->details->where('ecart', '!=', 0)->count();
                    @endphp
                    <h5 class="mb-0 {{ $ecartsCount > 0 ? 'text-danger' : 'text-success' }}">
                        {{ $ecartsCount }} produit(s)
                    </h5>
                </div>
            </div>
        </div>
    </div>

    @if($inventaire->notes)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-2">Notes :</h6>
            <p class="mb-0 text-muted">{{ $inventaire->notes }}</p>
        </div>
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Liste des produits</h5>
                @if($inventaire->statut == 'brouillon')
                    <button type="submit" form="form-saisie" class="btn btn-primary btn-sm px-3 shadow-sm">
                        <i class="bi bi-save me-2"></i>Enregistrer les modifications
                    </button>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <form action="{{ route('inventaires.updateReel', $inventaire->id_inventaire) }}" method="POST" id="form-saisie">
                @csrf
                @method('PATCH')
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="px-4 py-3">Produit</th>
                                <th class="py-3 text-center">Stock Théorique</th>
                                <th class="py-3 text-center" style="width: 200px;">Stock Réel (Compté)</th>
                                <th class="py-3 text-center">Écart</th>
                                <th class="py-3 text-center">Impact</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inventaire->details as $index => $detail)
                            <tr>
                                <td class="px-4">
                                    <div class="fw-bold">{{ $detail->produit->designation }}</div>
                                    <div class="small text-muted">REF: {{ $detail->produit->ref_produit }}</div>
                                    <input type="hidden" name="details[{{ $index }}][id_details_inventaire]" value="{{ $detail->id_details_inventaire }}">
                                </td>
                                <td class="text-center">
                                    <span class="fs-6 fw-bold text-muted">{{ $detail->stock_theorique }}</span>
                                </td>
                                <td class="text-center">
                                    @if($inventaire->statut == 'brouillon')
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="any" class="form-control text-center fw-bold bg-light border-primary border-opacity-25" 
                                                   name="details[{{ $index }}][stock_reel]" 
                                                   value="{{ old("details.$index.stock_reel", $detail->stock_reel) }}"
                                                   oninput="calculateEcart(this, {{ $detail->stock_theorique }}, {{ $index }})">
                                        </div>
                                    @else
                                        <span class="fs-6 fw-bold">{{ $detail->stock_reel }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span id="ecart-{{ $index }}" class="badge {{ $detail->ecart == 0 ? 'bg-secondary-soft text-secondary' : ($detail->ecart > 0 ? 'bg-success-soft text-success' : 'bg-danger-soft text-danger') }} px-3 py-2 rounded-pill">
                                        {{ $detail->ecart > 0 ? '+' : '' }}{{ $detail->ecart }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span id="impact-{{ $index }}" class="small fw-bold {{ $detail->ecart == 0 ? 'text-muted' : ($detail->ecart > 0 ? 'text-success' : 'text-danger') }}">
                                        @if($detail->ecart == 0)
                                            Conforme
                                        @elseif($detail->ecart > 0)
                                            Surplus
                                        @else
                                            Manquant
                                        @endif
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
    .bg-danger-soft { background-color: rgba(220, 53, 69, 0.1); }
    .bg-secondary-soft { background-color: rgba(108, 117, 125, 0.1); }
</style>

<script>
    function calculateEcart(input, theorique, index) {
        const reel = parseFloat(input.value) || 0;
        const ecart = reel - theorique;
        const ecartBadge = document.getElementById(`ecart-${index}`);
        const impactSpan = document.getElementById(`impact-${index}`);

        ecartBadge.textContent = (ecart > 0 ? '+' : '') + ecart;
        
        if (ecart === 0) {
            ecartBadge.className = 'badge bg-secondary-soft text-secondary px-3 py-2 rounded-pill';
            impactSpan.textContent = 'Conforme';
            impactSpan.className = 'small fw-bold text-muted';
        } else if (ecart > 0) {
            ecartBadge.className = 'badge bg-success-soft text-success px-3 py-2 rounded-pill';
            impactSpan.textContent = 'Surplus';
            impactSpan.className = 'small fw-bold text-success';
        } else {
            ecartBadge.className = 'badge bg-danger-soft text-danger px-3 py-2 rounded-pill';
            impactSpan.textContent = 'Manquant';
            impactSpan.className = 'small fw-bold text-danger';
        }
    }

    function confirmValidation() {
        if (confirm('Êtes-vous sûr de vouloir valider cet inventaire ? Cette action ajustera définitivement les stocks en fonction des écarts constatés.')) {
            document.getElementById('form-valider').submit();
        }
    }
</script>
@endsection
