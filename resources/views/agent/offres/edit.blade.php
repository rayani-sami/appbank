@extends('layouts.dashboard')
@section('title','Modifier Offre')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('agent.offres.index') }}">Offres</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card bh-card p-4">
            <h5 class="fw-bold mb-4"><i class="fa fa-edit me-2 text-primary"></i>Modifier : {{ Str::limit($offre->titre, 40) }}</h5>
            <form method="POST" action="{{ route('agent.offres.update', $offre) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Titre *</label>
                        <input type="text" name="titre" class="form-control" value="{{ old('titre', $offre->titre) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Catégorie</label>
                        <select name="categorie_id" class="form-select">
                            <option value="">— Choisir —</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('categorie_id', $offre->categorie_id)==$cat->id?'selected':'' }}>{{ $cat->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nouvelle image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description *</label>
                        <textarea name="description" class="form-control" rows="4" required>{{ old('description', $offre->description) }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Taux (%)</label>
                        <input type="number" step="0.01" name="taux_interet" class="form-control" value="{{ old('taux_interet', $offre->taux_interet) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Durée (mois)</label>
                        <input type="number" name="duree_mois" class="form-control" value="{{ old('duree_mois', $offre->duree_mois) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Montant min (DT)</label>
                        <input type="number" step="0.001" name="montant_min" class="form-control" value="{{ old('montant_min', $offre->montant_min) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Montant max (DT)</label>
                        <input type="number" step="0.001" name="montant_max" class="form-control" value="{{ old('montant_max', $offre->montant_max) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date début</label>
                        <input type="date" name="date_debut" class="form-control" value="{{ old('date_debut', $offre->date_debut?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date fin</label>
                        <input type="date" name="date_fin" class="form-control" value="{{ old('date_fin', $offre->date_fin?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="est_active" id="est_active" value="1" {{ $offre->est_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="est_active">Offre active</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-bh-primary px-4"><i class="fa fa-save me-1"></i>Enregistrer</button>
                    <a href="{{ route('agent.offres.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
