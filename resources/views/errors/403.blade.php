@extends('layouts.app')
@section('title', 'Accès refusé')
@section('content')
<div class="container py-5 text-center">
    <div class="py-5">
        <div style="font-size:100px;color:var(--bh-navy);opacity:.15;font-weight:900;line-height:1">403</div>
        <div class="bh-logo-circle mx-auto mb-4" style="width:70px;height:70px;margin-top:-30px">
            <i class="fa fa-ban text-white" style="font-size:28px"></i>
        </div>
        <h2 class="fw-bold mb-2">Accès non autorisé</h2>
        <p class="text-muted mb-4">Vous n'avez pas les droits nécessaires pour accéder à cette page.</p>
        <div class="d-flex gap-3 justify-content-center">
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4">
                <i class="fa fa-arrow-left me-2"></i>Retour
            </a>
            <a href="{{ route('home') }}" class="btn btn-bh-primary px-4">
                <i class="fa fa-home me-2"></i>Accueil
            </a>
        </div>
    </div>
</div>
@endsection
