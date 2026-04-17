@extends('layouts.dashboard')
@section('title','Nouvelle Offre')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('agent.offres.index') }}">Offres</a></li>
    <li class="breadcrumb-item active">Créer</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card bh-card p-4">
            <h5 class="fw-bold mb-4"><i class="fa fa-plus-circle me-2 text-primary"></i>Nouvelle offre bancaire</h5>
            <form method="POST" action="{{ route('agent.offres.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Titre de l'offre *</label>
                        <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror" value="{{ old('titre') }}" required placeholder="Ex: Crédit Immobilier BH Habitat">
                        @error('titre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Catégorie</label>
                        <select name="categorie_id" class="form-select">
                            <option value="">— Choisir une catégorie —</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('categorie_id')==$cat->id?'selected':'' }}>{{ $cat->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Image (optionnel)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description *</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" required placeholder="Décrivez l'offre en détail...">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Taux d'intérêt (%)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="taux_interet" class="form-control" value="{{ old('taux_interet') }}" placeholder="Ex: 7.5">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Durée (mois)</label>
                        <input type="number" name="duree_mois" class="form-control" value="{{ old('duree_mois') }}" placeholder="Ex: 300">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Montant min (DT)</label>
                        <input type="number" step="0.001" name="montant_min" class="form-control" value="{{ old('montant_min') }}" placeholder="Ex: 10000">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Montant max (DT)</label>
                        <input type="number" step="0.001" name="montant_max" class="form-control" value="{{ old('montant_max') }}" placeholder="Ex: 500000">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date début</label>
                        <input type="date" name="date_debut" class="form-control" value="{{ old('date_debut') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date fin</label>
                        <input type="date" name="date_fin" class="form-control" value="{{ old('date_fin') }}">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="est_active" id="est_active" value="1" checked>
                            <label class="form-check-label fw-semibold" for="est_active">Publier immédiatement</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-bh-primary px-4"><i class="fa fa-save me-1"></i>Créer l'offre</button>
                    <a href="{{ route('agent.offres.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
