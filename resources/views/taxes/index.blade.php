@extends('layouts.app')

@section('title', 'Gestion des Taxes')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Taxes</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('taxes.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i> Nouvelle Taxe
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Taux (%)</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($taxes as $taxe)
                    <tr>
                        <td>{{ $taxe->id_taxe }}</td>
                        <td>{{ $taxe->nom }}</td>
                        <td>{{ number_format($taxe->taux, 2) }}%</td>
                        <td>
                            <span class="badge {{ $taxe->actif ? 'bg-success' : 'bg-danger' }}">
                                {{ $taxe->actif ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('taxes.edit', $taxe->id_taxe) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('taxes.destroy', $taxe->id_taxe) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr ?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
