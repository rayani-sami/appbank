@extends('layouts.app')
@section('title', 'Inscription')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="text-center mb-4">
                <div class="bh-logo-circle mx-auto mb-3" style="width:60px;height:60px"><span style="font-size:22px">BH</span></div>
                <h4 class="fw-bold">Créer un compte client</h4>
                <p class="text-muted">Rejoignez BH Bank et accédez à tous nos services</p>
            </div>
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Prénom <span class="text-danger">*</span></label>
                                <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                                    value="{{ old('prenom') }}" placeholder="Votre prénom" required>
                                @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                                    value="{{ old('nom') }}" placeholder="Votre nom" required>
                                @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">E-mail <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="votre@email.com" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">CIN <span class="text-danger">*</span></label>
                                <input type="text" name="cin" maxlength="8" class="form-control @error('cin') is-invalid @enderror"
                                    value="{{ old('cin') }}" placeholder="12345678" required>
                                @error('cin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Téléphone</label>
                                <input type="text" name="telephone" class="form-control"
                                    value="{{ old('telephone') }}" placeholder="+216 XX XXX XXX">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Adresse</label>
                                <input type="text" name="adresse" class="form-control"
                                    value="{{ old('adresse') }}" placeholder="Votre adresse">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Mot de passe <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Min. 8 caractères" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Confirmer <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-bh-primary w-100 py-2 fw-semibold mt-4">
                            <i class="fa fa-user-plus me-2"></i>Créer mon compte
                        </button>
                    </form>
                    <hr class="my-3">
                    <p class="text-center text-muted small mb-0">
                        Déjà un compte ? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Se connecter</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
