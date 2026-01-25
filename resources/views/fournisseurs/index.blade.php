@extends('layouts.app')

@section('title', 'Liste des Fournisseurs')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Fournisseurs</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('fournisseurs.create') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-plus"></i> Nouveau Fournisseur
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Ville</th>
                        <th>NIF/STAT</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fournisseurs as $fournisseur)
                    <tr>
                        <td>{{ $fournisseur->nom }}</td>
                        <td>{{ $fournisseur->email }}</td>
                        <td>{{ $fournisseur->telephone }}</td>
                        <td>{{ $fournisseur->ville }}</td>
                        <td>
                            <small class="text-muted">NIF: {{ $fournisseur->nif }}</small><br>
                            <small class="text-muted">STAT: {{ $fournisseur->stat }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $fournisseur->actif ? 'bg-success' : 'bg-danger' }}">
                                {{ $fournisseur->actif ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('fournisseurs.show', $fournisseur->id_fournisseur) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('fournisseurs.edit', $fournisseur->id_fournisseur) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $fournisseurs->links() }}
    </div>
</div>
@endsection
