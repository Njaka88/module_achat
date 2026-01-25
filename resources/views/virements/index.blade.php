@extends('layouts.app')

@section('title', 'Transferts de Stock (Virements)')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Virements de Stock</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('virements.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus"></i> Nouveau Virement
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Dépôt Départ</th>
                        <th>Dépôt Arrivée</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($virements as $virement)
                    <tr>
                        <td>{{ $virement->reference }}</td>
                        <td>{{ $virement->depotDepart->nom }}</td>
                        <td>{{ $virement->depotArrivee->nom }}</td>
                        <td>{{ \Carbon\Carbon::parse($virement->date_virement)->format('d/m/Y H:i') }}</td>
                        <td>
                            @php
                                $badgeClass = [
                                    'en_attente' => 'bg-warning text-dark',
                                    'complete' => 'bg-success',
                                    'annule' => 'bg-danger',
                                ][$virement->statut] ?? 'bg-light';
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($virement->statut) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('virements.show', $virement->id_virement) }}" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $virements->links() }}
    </div>
</div>
@endsection
