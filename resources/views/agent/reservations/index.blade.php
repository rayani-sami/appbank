@extends('layouts.dashboard')
@section('title','Rendez-vous')
@section('breadcrumb')
    <li class="breadcrumb-item active">Rendez-vous</li>
@endsection
@section('content')
<h4 class="fw-bold mb-4">Gestion des Rendez-vous</h4>
<form method="GET" class="card bh-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <select name="statut" class="form-select form-select-sm">
                <option value="">Tous statuts</option>
                <option value="en_attente" {{ request('statut')=='en_attente'?'selected':'' }}>En attente</option>
                <option value="accepte" {{ request('statut')=='accepte'?'selected':'' }}>Accepté</option>
                <option value="refuse" {{ request('statut')=='refuse'?'selected':'' }}>Refusé</option>
                <option value="annule" {{ request('statut')=='annule'?'selected':'' }}>Annulé</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
        </div>
        <div class="col-auto">
            <button class="btn btn-bh-primary btn-sm"><i class="fa fa-filter me-1"></i>Filtrer</button>
            <a href="{{ route('agent.reservations.index') }}" class="btn btn-outline-secondary btn-sm ms-1"><i class="fa fa-times"></i></a>
        </div>
    </div>
</form>
<div class="card bh-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Client</th><th>Agence</th><th>Date & Heure</th><th>Motif</th><th>Statut</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($reservations as $r)
                <tr>
                    <td>
                        <div class="fw-semibold small">{{ $r->client->nom_complet }}</div>
                        <div class="text-muted" style="font-size:11px">{{ $r->client->telephone }}</div>
                    </td>
                    <td class="small">{{ $r->agence->nom }}</td>
                    <td class="small">{{ $r->date_rdv->format('d/m/Y') }}<br><span class="text-muted">{{ substr($r->heure_rdv,0,5) }}</span></td>
                    <td class="small">{{ Str::limit($r->motif,35) }}</td>
                    <td><span class="badge bg-{{ $r->statutClass() }}">{{ $r->statutLabel() }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('agent.reservations.show', $r) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucun rendez-vous</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reservations->hasPages())
    <div class="card-footer bg-white">{{ $reservations->appends(request()->query())->links() }}</div>
    @endif
</div>
@endsection
