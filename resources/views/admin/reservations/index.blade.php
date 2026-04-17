@extends('layouts.dashboard')
@section('title','Toutes les Réservations')
@section('breadcrumb')
    <li class="breadcrumb-item active">Réservations</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Toutes les Réservations</h4>
        <p class="text-muted small mb-0">Suivi global des rendez-vous</p>
    </div>
</div>

<form method="GET" class="card bh-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <select name="statut" class="form-select form-select-sm">
                <option value="">Tous les statuts</option>
                <option value="en_attente" {{ request('statut')=='en_attente'?'selected':'' }}>En attente</option>
                <option value="accepte"    {{ request('statut')=='accepte'?'selected':'' }}>Acceptées</option>
                <option value="refuse"     {{ request('statut')=='refuse'?'selected':'' }}>Refusées</option>
                <option value="annule"     {{ request('statut')=='annule'?'selected':'' }}>Annulées</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
        </div>
        <div class="col-auto">
            <button class="btn btn-bh-primary btn-sm"><i class="fa fa-filter me-1"></i>Filtrer</button>
            <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-secondary btn-sm ms-1"><i class="fa fa-times"></i></a>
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
                    <th>Agent</th>
                    <th>Agence</th>
                    <th>Date & Heure</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $r)
                <tr>
                    <td class="text-muted small">{{ $r->id }}</td>
                    <td>
                        <div class="fw-semibold small">{{ $r->client->nom_complet }}</div>
                        <div class="text-muted" style="font-size:11px">{{ $r->client->telephone }}</div>
                    </td>
                    <td class="small">{{ $r->agent ? $r->agent->nom_complet : '<span class="text-muted">Non assigné</span>' }}</td>
                    <td class="small">{{ $r->agence->nom }}</td>
                    <td class="small">
                        {{ $r->date_rdv->format('d/m/Y') }}<br>
                        <span class="text-muted">{{ substr($r->heure_rdv,0,5) }}</span>
                    </td>
                    <td class="small">{{ Str::limit($r->motif,30) }}</td>
                    <td><span class="badge bg-{{ $r->statutClass() }}">{{ $r->statutLabel() }}</span></td>
                    <td class="text-end">
                        <form action="{{ route('admin.reservations.destroy', $r) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer cette réservation ?">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        <i class="fa fa-calendar-times fa-2x mb-2 d-block"></i>
                        Aucune réservation trouvée
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reservations->hasPages())
    <div class="card-footer bg-white">{{ $reservations->appends(request()->query())->links() }}</div>
    @endif
</div>
@endsection
