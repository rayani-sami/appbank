@extends('layouts.dashboard')
@section('title','Modifier Agence')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.agences.index') }}">Agences</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card bh-card p-4">
            <h5 class="fw-bold mb-4"><i class="fa fa-building me-2 text-primary"></i>Modifier : {{ $agence->nom }}</h5>
            <form method="POST" action="{{ route('admin.agences.update', $agence) }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Nom *</label>
                        <input type="text" name="nom" class="form-control" value="{{ old('nom', $agence->nom) }}" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Adresse *</label>
                        <input type="text" name="adresse" class="form-control" value="{{ old('adresse', $agence->adresse) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Ville *</label>
                        <input type="text" name="ville" class="form-control" value="{{ old('ville', $agence->ville) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" name="telephone" class="form-control" value="{{ old('telephone', $agence->telephone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $agence->email) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Heure ouverture *</label>
                        <input type="time" name="heure_ouverture" class="form-control" value="{{ old('heure_ouverture', substr($agence->heure_ouverture,0,5)) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Heure fermeture *</label>
                        <input type="time" name="heure_fermeture" class="form-control" value="{{ old('heure_fermeture', substr($agence->heure_fermeture,0,5)) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold"><i class="fa fa-map-marker-alt me-1 text-danger"></i>Localisation (cliquez pour déplacer)</label>
                        <div id="map-create" class="mb-2"></div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label small">Latitude</label>
                                <input type="number" step="any" name="latitude" id="lat_input" class="form-control" value="{{ old('latitude', $agence->latitude) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Longitude</label>
                                <input type="number" step="any" name="longitude" id="lng_input" class="form-control" value="{{ old('longitude', $agence->longitude) }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="est_active" id="est_active" value="1" {{ $agence->est_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="est_active">Agence active</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-bh-primary px-4"><i class="fa fa-save me-1"></i>Enregistrer</button>
                    <a href="{{ route('admin.agences.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
var initLat = {{ $agence->latitude ?? 34.0 }};
var initLng = {{ $agence->longitude ?? 9.5 }};
var initZoom = {{ $agence->latitude ? 14 : 6 }};
var map = L.map('map-create').setView([initLat, initLng], initZoom);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {attribution:'© OpenStreetMap'}).addTo(map);
var latInput = document.getElementById('lat_input');
var lngInput = document.getElementById('lng_input');
var marker = L.marker([initLat, initLng]).addTo(map);
map.on('click', function(e) {
    latInput.value = e.latlng.lat.toFixed(7);
    lngInput.value = e.latlng.lng.toFixed(7);
    marker.setLatLng(e.latlng);
});
</script>
@endpush
@endsection
