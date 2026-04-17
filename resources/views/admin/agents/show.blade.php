@extends('layouts.dashboard')
@section('title','Détail Agent')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.agents.index') }}">Agents</a></li>
    <li class="breadcrumb-item active">{{ $agent->nom_complet }}</li>
@endsection
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card bh-card text-center p-4">
            <div class="bh-avatar mx-auto mb-3" style="background:var(--bh-navy)">{{ strtoupper(substr($agent->prenom,0,1)) }}</div>
            <h5 class="fw-bold">{{ $agent->nom_complet }}</h5>
            <p class="text-muted small">{{ $agent->email }}</p>
            <span class="badge bg-{{ $agent->statut === 'actif' ? 'success' : 'danger' }} px-3 py-2 mb-3">{{ ucfirst($agent->statut) }}</span>
            <hr>
            <div class="text-start small">
                <div class="mb-2"><i class="fa fa-id-card me-2 text-muted"></i><strong>CIN :</strong> {{ $agent->cin ?? '—' }}</div>
                <div class="mb-2"><i class="fa fa-phone me-2 text-muted"></i><strong>Tél :</strong> {{ $agent->telephone ?? '—' }}</div>
                <div><i class="fa fa-calendar me-2 text-muted"></i><strong>Créé :</strong> {{ $agent->created_at->format('d/m/Y') }}</div>
            </div>
            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('admin.agents.edit', $agent) }}" class="btn btn-sm btn-outline-primary flex-grow-1"><i class="fa fa-edit me-1"></i>Modifier</a>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card bh-card mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa fa-tags me-2 text-primary"></i>Offres publiées ({{ $agent->offres->count() }})</h6>
            </div>
            <div class="list-group list-group-flush">
                @forelse($agent->offres as $offre)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold small">{{ $offre->titre }}</div>
                        <div class="text-muted" style="font-size:11px">{{ $offre->created_at->format('d/m/Y') }}</div>
                    </div>
                    <span class="badge bg-{{ $offre->est_active ? 'success' : 'secondary' }}">{{ $offre->est_active ? 'Active' : 'Inactive' }}</span>
                </div>
                @empty
                <div class="list-group-item text-muted small py-3 text-center">Aucune offre</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
<a href="{{ route('admin.agents.index') }}" class="btn btn-outline-secondary mt-2">
    <i class="fa fa-arrow-left me-1"></i>Retour
</a>
@endsection
