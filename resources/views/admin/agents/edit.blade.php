@extends('layouts.dashboard')
@section('title','Modifier Agent')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.agents.index') }}">Agents</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card bh-card p-4">
            <h5 class="fw-bold mb-4"><i class="fa fa-user-edit me-2 text-primary"></i>Modifier : {{ $agent->nom_complet }}</h5>
            <form method="POST" action="{{ route('admin.agents.update', $agent) }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Prénom *</label>
                        <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror" value="{{ old('prenom', $agent->prenom) }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Nom *</label>
                        <input type="text" name="nom" class="form-control" value="{{ old('nom', $agent->nom) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Email *</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $agent->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" name="telephone" class="form-control" value="{{ old('telephone', $agent->telephone) }}">
                    </div>
                    <div class="col-12"><hr><p class="small text-muted">Laisser vide pour conserver le mot de passe actuel.</p></div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Nouveau mot de passe</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Confirmer</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-bh-primary px-4"><i class="fa fa-save me-1"></i>Enregistrer</button>
                    <a href="{{ route('admin.agents.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
