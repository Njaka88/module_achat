@extends('layouts.app')

@section('title', 'Détails Bon de Commande')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Bon de Commande : {{ $bonCommande->reference }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        @if($bonCommande->statut == 'en_attente')
            <form action="{{ route('bons-commande.update-statut', $bonCommande->id_bc) }}" method="POST" class="d-inline me-2">
                @csrf
                @method('PATCH')
                <input type="hidden" name="statut" value="approuve">
                <button type="submit" class="btn btn-sm btn-success">
                    <i class="bi bi-check-circle"></i> Approuver
                </button>
            </form>
            <form action="{{ route('bons-commande.update-statut', $bonCommande->id_bc) }}" method="POST" class="d-inline me-2">
                @csrf
                @method('PATCH')
                <input type="hidden" name="statut" value="annule">
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="bi bi-x-circle"></i> Annuler
                </button>
            </form>
        @endif

        @if($bonCommande->statut == 'approuve')
            <form action="{{ route('bons-commande.update-statut', $bonCommande->id_bc) }}" method="POST" class="d-inline me-2">
                @csrf
                @method('PATCH')
                <input type="hidden" name="statut" value="reçu_total">
                <button type="submit" class="btn btn-sm btn-primary" onclick="return confirm('Confirmer la réception totale et la mise à jour des stocks ?')">
                    <i class="bi bi-box-seam"></i> Confirmer Réception Totale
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
                <p><strong>Fournisseur:</strong> {{ $bonCommande->fournisseur->nom }}</p>
                <p><strong>Date:</strong> {{ date('d/m/Y', strtotime($bonCommande->date_commande)) }}</p>
                <p><strong>Statut:</strong> 
                    <span class="badge @if($bonCommande->statut == 'en_attente') bg-warning @elseif($bonCommande->statut == 'approuve') bg-info @elseif($bonCommande->statut == 'reçu_total') bg-success @else bg-danger @endif">
                        {{ str_replace('_', ' ', ucfirst($bonCommande->statut)) }}
                    </span>
                </p>
                @if($bonCommande->id_da)
                    <p><strong>Issu de la DA:</strong> 
                        <a href="{{ route('demandes-achat.show', $bonCommande->id_da) }}">{{ $bonCommande->demandeAchat->reference }}</a>
                    </p>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-light"><strong>Résumé Financier</strong></div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Total HT:</span>
                    <span class="fw-bold">{{ number_format($bonCommande->total_ht, 2, ',', ' ') }} Ar</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Total TVA:</span>
                    <span class="fw-bold">{{ number_format($bonCommande->total_tva, 2, ',', ' ') }} Ar</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="h5">Total TTC:</span>
                    <span class="h5 text-primary">{{ number_format($bonCommande->total_ttc, 2, ',', ' ') }} Ar</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light"><strong>Détails des Articles</strong></div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th class="text-center">Qté Commandée</th>
                            <th class="text-end">Prix Unit. HT</th>
                            <th class="text-end">Total HT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bonCommande->details as $detail)
                        <tr>
                            <td>
                                <strong>{{ $detail->produit->nom }}</strong><br>
                                <small class="text-muted">{{ $detail->produit->categorie->libelle ?? '' }}</small>
                            </td>
                            <td class="text-center">{{ $detail->quantite_commandee }}</td>
                            <td class="text-end">{{ number_format($detail->prix_unitaire_ht, 2, ',', ' ') }} Ar</td>
                            <td class="text-end">{{ number_format($detail->total_ligne_ht, 2, ',', ' ') }} Ar</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
