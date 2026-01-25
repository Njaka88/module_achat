@extends('layouts.app')

@section('title', 'Détails du Virement')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Virement : {{ $virement->reference }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        @if($virement->statut == 'en_attente')
            <form action="{{ route('virements.update-statut', $virement->id_virement) }}" method="POST" class="d-inline me-2">
                @csrf
                @method('PATCH')
                <input type="hidden" name="statut" value="complete">
                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Confirmer le transfert effectif des stocks ?')">
                    <i class="bi bi-check-circle"></i> Confirmer le Transfert
                </button>
            </form>
            <form action="{{ route('virements.update-statut', $virement->id_virement) }}" method="POST" class="d-inline me-2">
                @csrf
                @method('PATCH')
                <input type="hidden" name="statut" value="annule">
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="bi bi-x-circle"></i> Annuler
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-light"><strong>Informations</strong></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small text-uppercase">Dépôt Source</label>
                    <div class="h5">{{ $virement->depotDepart->nom }}</div>
                </div>
                <div class="mb-3 text-center">
                    <i class="bi bi-arrow-down h3"></i>
                </div>
                <div class="mb-3">
                    <label class="text-muted small text-uppercase">Dépôt Destination</label>
                    <div class="h5">{{ $virement->depotArrivee->nom }}</div>
                </div>
                <hr>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($virement->date_virement)->format('d/m/Y H:i') }}</p>
                <p><strong>Statut:</strong> 
                    <span class="badge @if($virement->statut == 'en_attente') bg-warning @elseif($virement->statut == 'complete') bg-success @else bg-danger @endif">
                        {{ ucfirst($virement->statut) }}
                    </span>
                </p>
            </div>
        </div>

        @if($virement->notes)
        <div class="card mb-4">
            <div class="card-header bg-light"><strong>Notes</strong></div>
            <div class="card-body">
                {{ $virement->notes }}
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light"><strong>Articles transférés</strong></div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th class="text-center">Quantité</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($virement->details as $detail)
                        <tr>
                            <td>
                                <strong>{{ $detail->produit->nom }}</strong><br>
                                <small class="text-muted">{{ $detail->produit->categorie->libelle ?? '' }}</small>
                            </td>
                            <td class="text-center">{{ $detail->quantite }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
