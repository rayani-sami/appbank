@extends('layouts.dashboard')
@section('title','Dashboard Agent')
@section('breadcrumb')
    <li class="breadcrumb-item active">Tableau de bord</li>
@endsection
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Bonjour, {{ auth()->user()->prenom }} 👋</h4>
    <p class="text-muted small">Gérez vos rendez-vous et offres bancaires</p>
</div>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card bh-stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bh-stat-icon" style="background:#fef9c3"><i class="fa fa-clock text-warning"></i></div>
                <div><div class="fw-bold fs-4">{{ $stats['en_attente'] }}</div><div class="text-muted small">En attente</div></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card bh-stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bh-stat-icon" style="background:#d1fae5"><i class="fa fa-check-circle text-success"></i></div>
                <div><div class="fw-bold fs-4">{{ $stats['acceptees'] }}</div><div class="text-muted small">Acceptées</div></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card bh-stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bh-stat-icon" style="background:#e0e7ff"><i class="fa fa-calendar text-indigo" style="color:#4f46e5"></i></div>
                <div><div class="fw-bold fs-4">{{ $stats['total_rdv'] }}</div><div class="text-muted small">Total RDV</div></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card bh-stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bh-stat-icon" style="background:#ede9fe"><i class="fa fa-tags" style="color:#7c3aed"></i></div>
                <div><div class="fw-bold fs-4">{{ $stats['mes_offres'] }}</div><div class="text-muted small">Mes offres</div></div>
            </div>
        </div>
    </div>
</div>

@if($stats['non_assignees'] > 0)
<div class="alert alert-warning d-flex align-items-center gap-2 mb-4">
    <i class="fa fa-exclamation-triangle fa-lg"></i>
    <div>
        <strong>{{ $stats['non_assignees'] }} demande(s) de RDV</strong> en attente d'un agent.
        <a href="{{ route('agent.reservations.index') }}" class="alert-link ms-1">Traiter maintenant →</a>
    </div>
</div>
@endif

<div class="card bh-card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fa fa-calendar-alt me-2 text-primary"></i>Demandes de rendez-vous</h6>
        <a href="{{ route('agent.reservations.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Client</th><th>Agence</th><th>Date</th><th>Motif</th><th>Statut</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($reservations as $r)
                <tr>
                    <td class="small fw-semibold">{{ $r->client->nom_complet }}</td>
                    <td class="small">{{ $r->agence->ville }}</td>
                    <td class="small">{{ $r->date_rdv->format('d/m/Y') }} à {{ substr($r->heure_rdv,0,5) }}</td>
                    <td class="small">{{ Str::limit($r->motif,30) }}</td>
                    <td><span class="badge bg-{{ $r->statutClass() }}">{{ $r->statutLabel() }}</span></td>
                    <td>
                        <a href="{{ route('agent.reservations.show', $r) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Aucune demande</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
