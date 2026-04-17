@extends('layouts.dashboard')
@section('title','Détail Rendez-vous')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('agent.reservations.index') }}">Rendez-vous</a></li>
    <li class="breadcrumb-item active">Détail</li>
@endsection
@section('content')
<div class="row g-4 justify-content-center">
    <div class="col-lg-8">
        <div class="card bh-card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="fa fa-calendar-check me-2 text-primary"></i>Demande de Rendez-vous #{{ $reservation->id }}</h6>
                <span class="badge bg-{{ $reservation->statutClass() }} px-3 py-2">{{ $reservation->statutLabel() }}</span>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="text-muted small fw-bold text-uppercase mb-3">Informations Client</h6>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bh-avatar">{{ strtoupper(substr($reservation->client->prenom,0,1)) }}</div>
                            <div>
                                <div class="fw-bold">{{ $reservation->client->nom_complet }}</div>
                                <div class="text-muted small">{{ $reservation->client->email }}</div>
                                <div class="text-muted small">{{ $reservation->client->telephone }}</div>
                                <div class="text-muted small">CIN : {{ $reservation->client->cin }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted small fw-bold text-uppercase mb-3">Rendez-vous</h6>
                        <div class="mb-2 small"><i class="fa fa-calendar me-2 text-primary"></i><strong>Date :</strong> {{ $reservation->date_rdv->format('d/m/Y') }}</div>
                        <div class="mb-2 small"><i class="fa fa-clock me-2 text-primary"></i><strong>Heure :</strong> {{ substr($reservation->heure_rdv,0,5) }}</div>
                        <div class="mb-2 small"><i class="fa fa-building me-2 text-primary"></i><strong>Agence :</strong> {{ $reservation->agence->nom }}</div>
                        <div class="mb-2 small"><i class="fa fa-map-marker-alt me-2 text-primary"></i>{{ $reservation->agence->adresse }}, {{ $reservation->agence->ville }}</div>
                    </div>
                    <div class="col-12">
                        <h6 class="text-muted small fw-bold text-uppercase mb-2">Motif</h6>
                        <p class="mb-1 fw-semibold">{{ $reservation->motif }}</p>
                        @if($reservation->description)
                        <p class="text-muted small">{{ $reservation->description }}</p>
                        @endif
                    </div>
                </div>

                @if($reservation->statut === 'en_attente')
                <hr>
                <h6 class="fw-bold mb-3">Traiter cette demande</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <form action="{{ route('agent.reservations.accepter', $reservation) }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Note pour le client</label>
                                <textarea name="note_agent" class="form-control form-control-sm" rows="2" placeholder="Message optionnel..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fa fa-check me-1"></i>Accepter le rendez-vous
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <form action="{{ route('agent.reservations.refuser', $reservation) }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Raison du refus</label>
                                <textarea name="note_agent" class="form-control form-control-sm" rows="2" placeholder="Expliquez le motif du refus..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fa fa-times me-1"></i>Refuser le rendez-vous
                            </button>
                        </form>
                    </div>
                </div>
                @elseif($reservation->note_agent)
                <hr>
                <h6 class="fw-bold mb-2">Note de l'agent</h6>
                <div class="alert alert-{{ $reservation->statut === 'accepte' ? 'success' : 'warning' }}">
                    {{ $reservation->note_agent }}
                </div>
                @endif
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('agent.reservations.index') }}" class="btn btn-outline-secondary">
                    <i class="fa fa-arrow-left me-1"></i>Retour
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
