@extends('layouts.dashboard')
@section('title','Mes Réservations')
@section('breadcrumb')
    <li class="breadcrumb-item active">Mes réservations</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Mes Réservations</h4>
    <a href="{{ route('client.reservations.create') }}" class="btn btn-bh-primary">
        <i class="fa fa-plus me-1"></i>Nouveau RDV
    </a>
</div>
<div class="card bh-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Date</th><th>Heure</th><th>Agence</th><th>Motif</th><th>Statut</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($reservations as $r)
                <tr>
                    <td class="fw-semibold small">{{ $r->date_rdv->format('d/m/Y') }}</td>
                    <td class="small">{{ substr($r->heure_rdv,0,5) }}</td>
                    <td class="small">{{ $r->agence->nom }}</td>
                    <td class="small">{{ Str::limit($r->motif, 40) }}</td>
                    <td><span class="badge bg-{{ $r->statutClass() }}">{{ $r->statutLabel() }}</span></td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('client.reservations.show', $r) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-eye"></i></a>
                            @if($r->statut === 'en_attente')
                            <a href="{{ route('client.reservations.edit', $r) }}" class="btn btn-sm btn-outline-secondary"><i class="fa fa-edit"></i></a>
                            <form action="{{ route('client.reservations.annuler', $r) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger" data-confirm="Annuler ce rendez-vous ?"><i class="fa fa-times"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="fa fa-calendar-times fa-3x mb-3 d-block"></i>
                        Aucune réservation pour l'instant.
                        <a href="{{ route('client.reservations.create') }}" class="d-block mt-2">Prendre mon premier rendez-vous</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reservations->hasPages())
    <div class="card-footer bg-white">{{ $reservations->appends(request()->query())->links() }}</div>
    @endif
</div>
@endsection
