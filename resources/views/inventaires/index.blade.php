@extends('layouts.app')

@section('title', 'Inventaires')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item active">Inventaires</li>
                </ol>
            </nav>
            <h2 class="h3 mb-0 fw-bold">Sessions d'Inventaire</h2>
        </div>
        <div>
            <a href="{{ route('inventaires.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Nouvel Inventaire
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="px-4 py-3">Référence</th>
                            <th class="py-3">Dépôt</th>
                            <th class="py-3">Date d'inventaire</th>
                            <th class="py-3">Statut</th>
                            <th class="py-3 text-end px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventaires as $inv)
                        <tr>
                            <td class="px-4">
                                <span class="fw-bold text-primary">{{ $inv->reference }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-xs me-2 bg-light text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="bi bi-house-door"></i>
                                    </div>
                                    {{ $inv->depot->nom }}
                                </div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($inv->date_inventaire)->format('d/m/Y') }}</td>
                            <td>
                                @if($inv->statut == 'valide')
                                    <span class="badge bg-success-soft text-success px-3 py-2 rounded-pill">
                                        <i class="bi bi-check-circle me-1"></i>Validé
                                    </span>
                                @elseif($inv->statut == 'annule')
                                    <span class="badge bg-danger-soft text-danger px-3 py-2 rounded-pill">
                                        <i class="bi bi-x-circle me-1"></i>Annulé
                                    </span>
                                @else
                                    <span class="badge bg-secondary-soft text-secondary px-3 py-2 rounded-pill">
                                        <i class="bi bi-clock me-1"></i>Brouillon
                                    </span>
                                @endif
                            </td>
                            <td class="text-end px-4">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('inventaires.show', $inv->id_inventaire) }}">
                                                <i class="bi bi-eye me-2 text-info"></i>{{ $inv->statut == 'brouillon' ? 'Saisir les écarts' : 'Voir les détails' }}
                                            </a>
                                        </li>
                                        @if($inv->statut == 'brouillon')
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('inventaires.valider', $inv->id_inventaire) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-success" onclick="return confirm('Valider l\'inventaire et ajuster les stocks ?')">
                                                    <i class="bi bi-check-circle me-2"></i>Valider l'inventaire
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-clipboard-x display-4 d-block mb-3"></i>
                                Aucun inventaire trouvé.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($inventaires->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $inventaires->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    .bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
    .bg-danger-soft { background-color: rgba(220, 53, 69, 0.1); }
    .bg-secondary-soft { background-color: rgba(108, 117, 125, 0.1); }
    .bg-primary-soft { background-color: rgba(13, 110, 253, 0.1); }
</style>
@endsection
