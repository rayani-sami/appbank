@extends('layouts.dashboard')
@section('title','Mon Profil')
@section('breadcrumb')
    <li class="breadcrumb-item active">Mon profil</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card bh-card p-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="bh-avatar" style="background:var(--bh-navy)">{{ strtoupper(substr(auth()->user()->prenom,0,1)) }}</div>
                <div>
                    <h5 class="fw-bold mb-0">{{ auth()->user()->nom_complet }}</h5>
                    <p class="text-muted small mb-0">{{ auth()->user()->email }}</p>
                    <span class="badge mt-1" style="background:var(--bh-navy)">Agent de Bank</span>
                </div>
            </div>
            <form method="POST" action="{{ route('agent.profil.update') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prénom</label>
                        <input type="text" name="prenom" class="form-control" value="{{ old('prenom', auth()->user()->prenom) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nom</label>
                        <input type="text" name="nom" class="form-control" value="{{ old('nom', auth()->user()->nom) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" name="telephone" class="form-control" value="{{ old('telephone', auth()->user()->telephone) }}">
                    </div>
                    <div class="col-12"><hr>
                        <p class="small text-muted mb-2">Laisser vide pour conserver le mot de passe actuel.</p>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Mot de passe actuel</label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nouveau</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Confirmer</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn btn-bh-primary px-4 mt-4">
                    <i class="fa fa-save me-1"></i>Enregistrer
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
