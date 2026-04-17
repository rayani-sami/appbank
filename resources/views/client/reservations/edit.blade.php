@extends('layouts.dashboard')
@section('title','Modifier Réservation')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('client.reservations.index') }}">Mes réservations</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card bh-card p-4">
            <h5 class="fw-bold mb-4"><i class="fa fa-edit me-2 text-primary"></i>Modifier le rendez-vous</h5>
            <form method="POST" action="{{ route('client.reservations.update', $reservation) }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Agence *</label>
                        <select name="agence_id" class="form-select" required>
                            @foreach($agences as $agence)
                            <option value="{{ $agence->id }}" {{ $reservation->agence_id == $agence->id ? 'selected':'' }}>
                                {{ $agence->nom }} — {{ $agence->ville }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Date *</label>
                        <input type="date" name="date_rdv" class="form-control"
                            value="{{ old('date_rdv', $reservation->date_rdv->format('Y-m-d')) }}"
                            min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Heure *</label>
                        <select name="heure_rdv" class="form-select" required>
                            @foreach(['08:00','08:30','09:00','09:30','10:00','10:30','11:00','11:30','13:00','13:30','14:00','14:30','15:00','15:30','16:00'] as $h)
                            <option value="{{ $h }}:00" {{ substr($reservation->heure_rdv,0,5) == $h ? 'selected':'' }}>{{ $h }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Motif *</label>
                        <input type="text" name="motif" class="form-control"
                            value="{{ old('motif', $reservation->motif) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $reservation->description) }}</textarea>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-bh-primary px-4"><i class="fa fa-save me-1"></i>Enregistrer</button>
                    <a href="{{ route('client.reservations.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
