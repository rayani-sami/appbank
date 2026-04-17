@extends('layouts.dashboard')
@section('title','Gestion Agents')
@section('breadcrumb')
    <li class="breadcrumb-item active">Agents</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Gestion des Agents</h4>
        <p class="text-muted small mb-0">{{ $agents->total() }} agent(s)</p>
    </div>
    <a href="{{ route('admin.agents.create') }}" class="btn btn-bh-primary">
        <i class="fa fa-plus me-1"></i>Nouvel agent
    </a>
</div>

<form method="GET" class="card bh-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="🔍 Nom, prénom, email...">
        </div>
        <div class="col-md-3">
            <select name="statut" class="form-select">
                <option value="">Tous</option>
                <option value="actif" {{ request('statut')=='actif'?'selected':'' }}>Actif</option>
                <option value="bloque" {{ request('statut')=='bloque'?'selected':'' }}>Bloqué</option>
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-bh-primary"><i class="fa fa-search me-1"></i>Filtrer</button>
            <a href="{{ route('admin.agents.index') }}" class="btn btn-outline-secondary ms-1"><i class="fa fa-times"></i></a>
        </div>
    </div>
</form>

<div class="card bh-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Agent</th><th>CIN</th><th>Téléphone</th><th>Statut</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($agents as $agent)
                <tr>
                    <td class="text-muted small">{{ $agent->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bh-avatar-sm" style="background:var(--bh-navy)">{{ strtoupper(substr($agent->prenom,0,1)) }}</div>
                            <div>
                                <div class="fw-semibold small">{{ $agent->nom_complet }}</div>
                                <div class="text-muted" style="font-size:11px">{{ $agent->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="small">{{ $agent->cin ?? '—' }}</td>
                    <td class="small">{{ $agent->telephone ?? '—' }}</td>
                    <td><span class="badge bg-{{ $agent->statut === 'actif' ? 'success' : 'danger' }}">{{ ucfirst($agent->statut) }}</span></td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.agents.show', $agent) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('admin.agents.edit', $agent) }}" class="btn btn-sm btn-outline-secondary"><i class="fa fa-edit"></i></a>
                            @if($agent->statut === 'actif')
                            <form action="{{ route('admin.agents.bloquer', $agent) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-warning" data-confirm="Bloquer cet agent ?"><i class="fa fa-ban"></i></button>
                            </form>
                            @else
                            <form action="{{ route('admin.agents.debloquer', $agent) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-success"><i class="fa fa-unlock"></i></button>
                            </form>
                            @endif
                            <form action="{{ route('admin.agents.destroy', $agent) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer cet agent ?"><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted"><i class="fa fa-user-tie fa-2x mb-2 d-block"></i>Aucun agent</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($agents->hasPages())
    <div class="card-footer bg-white">{{ $agents->appends(request()->query())->links() }}</div>
    @endif
</div>
@endsection
