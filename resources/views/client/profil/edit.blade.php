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
                <div class="bh-avatar">{{ strtoupper(substr($user->prenom,0,1)) }}</div>
                <div>
                    <h5 class="fw-bold mb-0">{{ $user->nom_complet }}</h5>
                    <p class="text-muted small mb-0">{{ $user->email }}</p>
                    <span class="badge bg-success mt-1">Client BH Bank</span>
                </div>
            </div>

            <form method="POST" action="{{ route('client.profil.update') }}" enctype="multipart/form-data">
                @csrf
                <h6 class="fw-bold text-muted text-uppercase small mb-3">Informations personnelles</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Prénom *</label>
                        <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                            value="{{ old('prenom', $user->prenom) }}" required>
                        @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nom *</label>
                        <input type="text" name="nom" class="form-control"
                            value="{{ old('nom', $user->nom) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" name="telephone" class="form-control"
                            value="{{ old('telephone', $user->telephone) }}" placeholder="+216 XX XXX XXX">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Photo de profil</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Adresse</label>
                        <input type="text" name="adresse" class="form-control"
                            value="{{ old('adresse', $user->adresse) }}" placeholder="Votre adresse">
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="fw-bold text-muted text-uppercase small mb-3">Changer le mot de passe</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Mot de passe actuel</label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nouveau</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 8 caractères">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Confirmer</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-bh-primary px-4 mt-4">
                    <i class="fa fa-save me-1"></i>Enregistrer les modifications
                </button>
            </form>

            <hr class="mt-4">
            <div class="row text-center">
                <div class="col-4">
                    <div class="fw-bold fs-5 text-primary">{{ $user->reservationsClient()->count() }}</div>
                    <div class="text-muted small">Réservations</div>
                </div>
                <div class="col-4">
                    <div class="fw-bold fs-5 text-success">{{ $user->reservationsClient()->where('statut','accepte')->count() }}</div>
                    <div class="text-muted small">Acceptées</div>
                </div>
                <div class="col-4">
                    <div class="fw-bold fs-5 text-warning">{{ $user->avis()->count() }}</div>
                    <div class="text-muted small">Avis publiés</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
