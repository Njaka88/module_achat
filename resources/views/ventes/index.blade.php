@extends('layouts.app')

@section('title', 'Historique des Ventes')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold text-dark mb-1">Historique des Ventes</h2>
        <p class="text-muted small">Consultez et analysez vos transactions passées</p>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="{{ route('ventes.create') }}" class="btn btn-primary shadow-sm px-4">
            <i class="bi bi-cart-plus me-2"></i> Nouvelle Vente
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light bg-opacity-50">
                    <tr>
                        <th class="ps-4 border-0 small text-uppercase text-muted">N° Ticket</th>
                        <th class="border-0 small text-uppercase text-muted">Date & Heure</th>
                        <th class="border-0 small text-uppercase text-muted">Client</th>
                        <th class="text-end border-0 small text-uppercase text-muted">Total</th>
                        <th class="text-end border-0 small text-uppercase text-muted">Marge</th>
                        <th class="text-center border-0 small text-uppercase text-muted">Paiement</th>
                        <th class="text-end pe-4 border-0 small text-uppercase text-muted">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $ticket)
                    @php
                        $margeTicket = $ticket->detailsVentes->sum(function($detail) {
                            return ($detail->prix_unitaire - $detail->prix_revient) * $detail->quantite;
                        });
                    @endphp
                    <tr>
                        <td class="ps-4 py-3 border-0 fw-bold text-primary">
                            #{{ str_pad($ticket->id_ticket, 6, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="py-3 border-0 text-muted small">
                            {{ date('d/m/Y', strtotime($ticket->date_vente)) }}<br>
                            {{ date('H:i', strtotime($ticket->date_vente)) }}
                        </td>
                        <td class="py-3 border-0 fw-medium">{{ $ticket->client->nom }}</td>
                        <td class="text-end py-3 border-0 fw-bold">
                            {{ number_format($ticket->total, 0, ',', ' ') }} Ar
                        </td>
                        <td class="text-end py-3 border-0">
                            <span class="badge {{ $margeTicket >= 0 ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $margeTicket >= 0 ? 'text-success' : 'text-danger' }} px-3 py-2 rounded-pill fw-bold">
                                {{ number_format($margeTicket, 0, ',', ' ') }} Ar
                            </span>
                        </td>
                        <td class="text-center py-3 border-0">
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill small text-uppercase">
                                {{ str_replace('_', ' ', $ticket->mode_paiement) }}
                            </span>
                        </td>
                        <td class="text-end pe-4 py-3 border-0">
                            <a href="{{ route('ventes.show', $ticket->id_ticket) }}" class="btn btn-sm btn-white border shadow-sm">
                                <i class="bi bi-eye text-primary me-1"></i> Détails
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($tickets instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="card-footer bg-white border-0 py-3">
        {{ $tickets->links() }}
    </div>
    @endif
</div>
@endsection
