@extends('layouts.app')

@section('title', 'Bons de commande')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Bons de commande (BC)</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('bons-commande.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus"></i> Nouveau BC
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Fournisseur</th>
                        <th>Date</th>
                        <th>Total TTC</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bons as $bc)
                    <tr>
                        <td>{{ $bc->reference }}</td>
                        <td>{{ $bc->fournisseur->nom }}</td>
                        <td>{{ \Carbon\Carbon::parse($bc->date_commande)->format('d/m/Y') }}</td>
                        <td>{{ number_format($bc->total_ttc, 2, ',', ' ') }} Ar</td>
                        <td>
                            @php
                                $badgeClass = [
                                    'en_attente' => 'bg-warning text-dark',
                                    'approuve' => 'bg-primary',
                                    'annule' => 'bg-danger',
                                    'reçu_partiel' => 'bg-info',
                                    'reçu_total' => 'bg-success',
                                ][$bc->statut] ?? 'bg-light';
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ str_replace('_', ' ', ucfirst($bc->statut)) }}</span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('bons-commande.show', $bc->id_bc) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(in_array($bc->statut, ['approuve', 'reçu_partiel']))
                                <form action="{{ route('bons-commande.updateStatut', $bc->id_bc) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="statut" value="reçu_total">
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Confirmer la réception totale">
                                        <i class="bi bi-box-seam"></i> Réceptionner
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $bons->links() }}
    </div>
</div>
@endsection
