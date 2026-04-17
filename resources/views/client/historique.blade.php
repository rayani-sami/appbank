@extends('layouts.dashboard')
@section('title','Mon Historique')
@section('breadcrumb')
    <li class="breadcrumb-item active">Historique</li>
@endsection
@section('content')
<h4 class="fw-bold mb-4">Mon Historique</h4>

<div class="row g-4">
    <!-- Historique RDV -->
    <div class="col-12">
        <div class="card bh-card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa fa-history me-2 text-primary"></i>Historique des rendez-vous</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Date</th><th>Heure</th><th>Agence</th><th>Motif</th><th>Agent</th><th>Statut</th><th>Note agent</th></tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $r)
                        <tr>
                            <td class="small fw-semibold">{{ $r->date_rdv->format('d/m/Y') }}</td>
                            <td class="small">{{ substr($r->heure_rdv,0,5) }}</td>
                            <td class="small">{{ $r->agence->nom }}</td>
                            <td class="small">{{ Str::limit($r->motif,35) }}</td>
                            <td class="small">{{ $r->agent ? $r->agent->nom_complet : '—' }}</td>
                            <td><span class="badge bg-{{ $r->statutClass() }}">{{ $r->statutLabel() }}</span></td>
                            <td class="small text-muted">{{ $r->note_agent ? Str::limit($r->note_agent,40) : '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Aucun historique</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($reservations->hasPages())
            <div class="card-footer bg-white">{{ $reservations->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
