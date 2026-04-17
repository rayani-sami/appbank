@extends('layouts.dashboard')
@section('title','Mes Offres')
@section('breadcrumb')
    <li class="breadcrumb-item active">Offres & Catalogues</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Offres & Catalogues</h4>
    <a href="{{ route('agent.offres.create') }}" class="btn btn-bh-primary"><i class="fa fa-plus me-1"></i>Nouvelle offre</a>
</div>
<form method="GET" class="card bh-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <select name="categorie_id" class="form-select form-select-sm">
                <option value="">Toutes catégories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('categorie_id')==$cat->id?'selected':'' }}>{{ $cat->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="statut" class="form-select form-select-sm">
                <option value="">Tous</option>
                <option value="active" {{ request('statut')=='active'?'selected':'' }}>Active</option>
                <option value="inactive" {{ request('statut')=='inactive'?'selected':'' }}>Inactive</option>
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-bh-primary btn-sm"><i class="fa fa-filter me-1"></i>Filtrer</button>
            <a href="{{ route('agent.offres.index') }}" class="btn btn-outline-secondary btn-sm ms-1"><i class="fa fa-times"></i></a>
        </div>
    </div>
</form>
<div class="row g-3">
    @forelse($offres as $offre)
    <div class="col-md-6 col-lg-4">
        <div class="card bh-card h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background:var(--bh-navy);color:white">
                <div>
                    <div class="fw-bold small">{{ Str::limit($offre->titre,35) }}</div>
                    <div style="font-size:11px;opacity:.7">{{ $offre->categorie?->nom ?? 'Non catégorisée' }}</div>
                </div>
                <span class="badge bg-{{ $offre->est_active ? 'success' : 'secondary' }}">{{ $offre->est_active ? 'Active' : 'Off' }}</span>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-2">{{ Str::limit($offre->description, 90) }}</p>
                <div class="d-flex flex-wrap gap-1">
                    @if($offre->taux_interet)<span class="badge bg-success-subtle text-success small">{{ $offre->taux_interet }}%</span>@endif
                    @if($offre->duree_mois)<span class="badge bg-info-subtle text-info small">{{ $offre->duree_mois }} mois</span>@endif
                    @if($offre->avis_count ?? $offre->avis->count())<span class="bh-stars small"><i class="fa fa-star"></i> {{ $offre->avis->count() }} avis</span>@endif
                </div>
            </div>
            <div class="card-footer bg-transparent d-flex gap-2">
                <a href="{{ route('agent.offres.edit', $offre) }}" class="btn btn-sm btn-outline-primary flex-grow-1"><i class="fa fa-edit me-1"></i>Modifier</a>
                <form action="{{ route('agent.offres.destroy', $offre) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer cette offre ?"><i class="fa fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <i class="fa fa-tags fa-3x mb-3 d-block"></i>
        Aucune offre. <a href="{{ route('agent.offres.create') }}">Créez votre première offre</a>
    </div>
    @endforelse
</div>
@if($offres->hasPages())
<div class="mt-4">{{ $offres->appends(request()->query())->links() }}</div>
@endif
@endsection
