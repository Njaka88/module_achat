@extends('layouts.app')

@section('title', 'Détails Demande d\'Achat')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Demande d'Achat : {{ $demandeAchat->reference }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        @if($demandeAchat->statut == 'en_attente')
            <form action="{{ route('demandes-achat.update-statut', $demandeAchat->id_da) }}" method="POST" class="d-inline me-2">
                @csrf
                @method('PATCH')
                <input type="hidden" name="statut" value="approuve">
                <button type="submit" class="btn btn-sm btn-success">
                    <i class="bi bi-check-circle"></i> Approuver
                </button>
            </form>
            <form action="{{ route('demandes-achat.update-statut', $demandeAchat->id_da) }}" method="POST" class="d-inline me-2">
                @csrf
                @method('PATCH')
                <input type="hidden" name="statut" value="rejete">
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="bi bi-x-circle"></i> Rejeter
                </button>
            </form>
        @endif

        @if($demandeAchat->statut == 'approuve')
            <a href="{{ route('bons-commande.create', ['id_da' => $demandeAchat->id_da]) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-cart-plus"></i> Transformer en Bon de Commande
            </a>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">Informations Générales</div>
            <div class="card-body">
                <p><strong>Référence:</strong> {{ $demandeAchat->reference }}</p>
                <p><strong>Date:</strong> {{ date('d/m/Y', strtotime($demandeAchat->date_demande)) }}</p>
                <p><strong>Demandeur:</strong> {{ $demandeAchat->demandeur->nom ?? 'Inconnu' }}</p>
                <p><strong>Statut:</strong> 
                    <span class="badge @if($demandeAchat->statut == 'en_attente') bg-warning @elseif($demandeAchat->statut == 'approuve') bg-success @elseif($demandeAchat->statut == 'rejete') bg-danger @else bg-info @endif">
                        {{ ucfirst($demandeAchat->statut) }}
                    </span>
                </p>
            </div>
        </div>
        
        @if($demandeAchat->notes)
        <div class="card mb-4">
            <div class="card-header">Notes / Justification</div>
            <div class="card-body">
                {{ $demandeAchat->notes }}
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Articles Demandés</div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th class="text-center">Quantité</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($demandeAchat->details as $detail)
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
