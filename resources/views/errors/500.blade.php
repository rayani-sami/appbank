@extends('layouts.app')
@section('title', 'Erreur serveur')
@section('content')
<div class="container py-5 text-center">
    <div class="py-5">
        <div style="font-size:100px;color:#dc3545;opacity:.15;font-weight:900;line-height:1">500</div>
        <div class="bh-logo-circle mx-auto mb-4" style="width:70px;height:70px;margin-top:-30px;background:#dc3545">
            <i class="fa fa-exclamation-triangle text-white" style="font-size:28px"></i>
        </div>
        <h2 class="fw-bold mb-2">Erreur interne du serveur</h2>
        <p class="text-muted mb-4">Une erreur inattendue s'est produite. Veuillez réessayer dans quelques instants.</p>
        <a href="{{ route('home') }}" class="btn btn-bh-primary px-4">
            <i class="fa fa-home me-2"></i>Retour à l'accueil
        </a>
    </div>
</div>
@endsection
