@extends('layouts.dashboard')
@section('title','Détail Réservation')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('client.reservations.index') }}">Mes réservations</a></li>
    <li class="breadcrumb-item active">Détail</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card bh-card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="fa fa-calendar-check me-2 text-primary"></i>Réservation #{{ $reservation->id }}</h6>
                <span class="badge bg-{{ $reservation->statutClass() }} px-3 py-2 fs-6">{{ $reservation->statutLabel() }}</span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background:#f8fafc">
                            <div class="text-muted small fw-bold mb-2">DATE & HEURE</div>
                            <div class="fs-5 fw-bold text-primary">{{ $reservation->date_rdv->format('d/m/Y') }}</div>
                            <div class="fw-semibold">{{ substr($reservation->heure_rdv,0,5) }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded" style="background:#f8fafc">
                            <div class="text-muted small fw-bold mb-2">AGENCE</div>
                            <div class="fw-bold">{{ $reservation->agence->nom }}</div>
                            <div class="text-muted small">{{ $reservation->agence->adresse }}, {{ $reservation->agence->ville }}</div>
                            @if($reservation->agence->telephone)
                            <div class="text-muted small"><i class="fa fa-phone me-1"></i>{{ $reservation->agence->telephone }}</div>
                            @endif
                        </div>
                    </div>

                    @if($reservation->agence->latitude)
                    <div class="col-12">
                        <div id="map-show" style="height:200px;border-radius:10px"></div>
                    </div>
                    @endif

                    <div class="col-12">
                        <div class="text-muted small fw-bold mb-1">MOTIF</div>
                        <p class="fw-semibold mb-0">{{ $reservation->motif }}</p>
                    </div>
                    @if($reservation->description)
                    <div class="col-12">
                        <div class="text-muted small fw-bold mb-1">DESCRIPTION</div>
                        <p class="mb-0">{{ $reservation->description }}</p>
                    </div>
                    @endif
                    @if($reservation->agent)
                    <div class="col-12">
                        <div class="text-muted small fw-bold mb-1">AGENT ASSIGNÉ</div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bh-avatar-sm" style="background:var(--bh-navy)">{{ strtoupper(substr($reservation->agent->prenom,0,1)) }}</div>
                            <span class="fw-semibold">{{ $reservation->agent->nom_complet }}</span>
                        </div>
                    </div>
                    @endif
                    @if($reservation->note_agent)
                    <div class="col-12">
                        <div class="alert alert-{{ $reservation->statut === 'accepte' ? 'success' : 'warning' }} mb-0">
                            <div class="fw-bold small mb-1">Message de l'agent :</div>
                            {{ $reservation->note_agent }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('client.reservations.index') }}" class="btn btn-outline-secondary">
                    <i class="fa fa-arrow-left me-1"></i>Retour
                </a>
                @if($reservation->statut === 'en_attente')
                <a href="{{ route('client.reservations.edit', $reservation) }}" class="btn btn-outline-primary">
                    <i class="fa fa-edit me-1"></i>Modifier
                </a>
                <form action="{{ route('client.reservations.annuler', $reservation) }}" method="POST" class="ms-auto">
                    @csrf
                    <button class="btn btn-outline-danger" data-confirm="Annuler ce rendez-vous ?">
                        <i class="fa fa-times me-1"></i>Annuler
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>

@if($reservation->agence->latitude)
@push('scripts')
<script>
var mapShow = L.map('map-show').setView([{{ $reservation->agence->latitude }}, {{ $reservation->agence->longitude }}], 15);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {attribution:'© OpenStreetMap'}).addTo(mapShow);
L.marker([{{ $reservation->agence->latitude }}, {{ $reservation->agence->longitude }}])
    .addTo(mapShow)
    .bindPopup('<strong>{{ $reservation->agence->nom }}</strong>').openPopup();
</script>
@endpush
@endif
@endsection
