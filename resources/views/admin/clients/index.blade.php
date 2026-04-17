@extends('layouts.dashboard')
@section('title','Gestion Clients')
@section('breadcrumb')
    <li class="breadcrumb-item active">Clients</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Gestion des Clients</h4>
        <p class="text-muted small mb-0">{{ $clients->total() }} client(s) enregistré(s)</p>
    </div>
</div>

<!-- Filtres -->
<form method="GET" class="card bh-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="🔍 Nom, prénom, email, CIN...">
        </div>
        <div class="col-md-3">
            <select name="statut" class="form-select">
                <option value="">Tous les statuts</option>
                <option value="actif" {{ request('statut')=='actif'?'selected':'' }}>Actif</option>
                <option value="bloque" {{ request('statut')=='bloque'?'selected':'' }}>Bloqué</option>
            </select>
        </div>
        <div class="col-md-auto">
            <button class="btn btn-bh-primary"><i class="fa fa-search me-1"></i>Filtrer</button>
            <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary ms-1"><i class="fa fa-times"></i></a>
        </div>
    </div>
</form>

<div class="card bh-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>CIN</th>
                    <th>Téléphone</th>
                    <th>Inscrit le</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                <tr>
                    <td class="text-muted small">{{ $client->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bh-avatar-sm">{{ strtoupper(substr($client->prenom,0,1)) }}</div>
                            <div>
                                <div class="fw-semibold small">{{ $client->nom_complet }}</div>
                                <div class="text-muted" style="font-size:11px">{{ $client->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="small">{{ $client->cin ?? '—' }}</td>
                    <td class="small">{{ $client->telephone ?? '—' }}</td>
                    <td class="small text-muted">{{ $client->created_at->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge bg-{{ $client->statut === 'actif' ? 'success' : 'danger' }}">
                            {{ ucfirst($client->statut) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                <i class="fa fa-eye"></i>
                            </a>
                            @if($client->statut === 'actif')
                            <form action="{{ route('admin.clients.bloquer', $client) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-warning" title="Bloquer" data-confirm="Bloquer {{ $client->nom_complet }} ?">
                                    <i class="fa fa-ban"></i>
                                </button>
                            </form>
                            @else
                            <form action="{{ route('admin.clients.debloquer', $client) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-success" title="Débloquer">
                                    <i class="fa fa-unlock"></i>
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Supprimer" data-confirm="Supprimer définitivement ce client ?">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="fa fa-users fa-2x mb-2 d-block"></i>
                        Aucun client trouvé
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($clients->hasPages())
    <div class="card-footer bg-white">{{ $clients->appends(request()->query())->links() }}</div>
    @endif
</div>
@endsection
