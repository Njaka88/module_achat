@extends('layouts.app')

@section('title', 'Demandes d\'achat')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Demandes d'achat (DA)</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('demandes-achat.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus"></i> Nouvelle DA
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
                        <th>Date</th>
                        <th>Demandeur</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($demandes as $da)
                    <tr>
                        <td>{{ $da->reference }}</td>
                        <td>{{ \Carbon\Carbon::parse($da->date_demande)->format('d/m/Y') }}</td>
                        <td>{{ $da->demandeur->name ?? 'N/A' }}</td>
                        <td>
                            @php
                                $badgeClass = [
                                    'brouillon' => 'bg-secondary',
                                    'en_attente' => 'bg-warning text-dark',
                                    'approuve' => 'bg-success',
                                    'rejete' => 'bg-danger',
                                    'transforme' => 'bg-info',
                                ][$da->statut] ?? 'bg-light';
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($da->statut) }}</span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('demandes-achat.show', $da->id_da) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($da->statut == 'approuve')
                                <a href="{{ route('bons-commande.create', ['id_da' => $da->id_da]) }}" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-cart-plus"></i> Commander
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $demandes->links() }}
    </div>
</div>
@endsection
