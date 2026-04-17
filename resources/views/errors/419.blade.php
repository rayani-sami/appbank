@extends('layouts.app')
@section('title', 'Session expirée')
@section('content')
<div class="container py-5 text-center">
    <div class="py-5">
        <div class="bh-logo-circle mx-auto mb-4" style="width:70px;height:70px">
            <i class="fa fa-clock text-white" style="font-size:28px"></i>
        </div>
        <h2 class="fw-bold mb-2">Session expirée</h2>
        <p class="text-muted mb-4">Votre session a expiré. Veuillez recharger la page et réessayer.</p>
        <a href="{{ url()->previous() }}" class="btn btn-bh-primary px-4">
            <i class="fa fa-redo me-2"></i>Réessayer
        </a>
    </div>
</div>
@endsection
