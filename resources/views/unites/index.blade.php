@extends('layouts.app')

@section('title', 'Unités de Mesure')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold text-dark mb-1">Unités de Mesure</h2>
        <p class="text-muted small">Gérez les unités utilisées pour vos produits</p>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="{{ route('unites.create') }}" class="btn btn-primary shadow-sm px-4">
            <i class="bi bi-plus-lg me-2"></i> Nouvelle Unité
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light bg-opacity-50">
                    <tr>
                        <th class="ps-4 border-0 small text-uppercase text-muted">ID</th>
                        <th class="border-0 small text-uppercase text-muted">Libellé</th>
                        <th class="border-0 small text-uppercase text-muted">Symbole</th>
                        <th class="text-end pe-4 border-0 small text-uppercase text-muted">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($unites as $unite)
                    <tr>
                        <td class="ps-4 py-3 border-0 text-muted">{{ $unite->id_unite }}</td>
                        <td class="py-3 border-0 fw-bold text-dark">{{ $unite->libelle }}</td>
                        <td class="py-3 border-0">
                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill fw-bold">
                                {{ $unite->symbole }}
                            </span>
                        </td>
                        <td class="text-end pe-4 py-3 border-0">
                            <div class="btn-group shadow-sm">
                                <a href="{{ route('unites.edit', $unite->id_unite) }}" class="btn btn-sm btn-white border" title="Modifier">
                                    <i class="bi bi-pencil text-primary"></i>
                                </a>
                                <form action="{{ route('unites.destroy', $unite->id_unite) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-white border text-danger" onclick="return confirm('Êtes-vous sûr ?')" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($unites instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="card-footer bg-white border-0 py-3">
        {{ $unites->links() }}
    </div>
    @endif
</div>
@endsection
