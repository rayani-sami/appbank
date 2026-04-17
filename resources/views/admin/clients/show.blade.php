@extends('layouts.dashboard')
@section('title','Détail Client')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.clients.index') }}">Clients</a></li>
    <li class="breadcrumb-item active">{{ $client->nom_complet }}</li>
@endsection
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card bh-card text-center p-4">
            <div class="bh-avatar mx-auto mb-3">{{ strtoupper(substr($client->prenom,0,1)) }}</div>
            <h5 class="fw-bold mb-0">{{ $client->nom_complet }}</h5>
            <p class="text-muted small mb-3">{{ $client->email }}</p>
            <span class="badge bg-{{ $client->statut === 'actif' ? 'success' : 'danger' }} px-3 py-2">
                {{ ucfirst($client->statut) }}
            </span>
            <hr>
            <div class="text-start small">
                <div class="mb-2"><i class="fa fa-id-card me-2 text-muted"></i><strong>CIN :</strong> {{ $client->cin ?? '—' }}</div>
                <div class="mb-2"><i class="fa fa-phone me-2 text-muted"></i><strong>Tél :</strong> {{ $client->telephone ?? '—' }}</div>
                <div class="mb-2"><i class="fa fa-map-marker-alt me-2 text-muted"></i><strong>Adresse :</strong> {{ $client->adresse ?? '—' }}</div>
                <div><i class="fa fa-calendar me-2 text-muted"></i><strong>Inscrit :</strong> {{ $client->created_at->format('d/m/Y') }}</div>
            </div>
            <div class="d-flex gap-2 mt-3">
                @if($client->statut === 'actif')
                <form action="{{ route('admin.clients.bloquer', $client) }}" method="POST" class="flex-grow-1">
                    @csrf
                    <button class="btn btn-warning w-100 btn-sm" data-confirm="Bloquer ce client ?">
                        <i class="fa fa-ban me-1"></i>Bloquer
                    </button>
                </form>
                @else
                <form action="{{ route('admin.clients.debloquer', $client) }}" method="POST" class="flex-grow-1">
                    @csrf
                    <button class="btn btn-success w-100 btn-sm">
                        <i class="fa fa-unlock me-1"></i>Débloquer
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card bh-card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa fa-calendar-alt me-2 text-primary"></i>Historique des réservations</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Date</th><th>Heure</th><th>Agence</th><th>Motif</th><th>Statut</th></tr>
                    </thead>
                    <tbody>
                        @forelse($client->reservationsClient as $r)
                        <tr>
                            <td class="small">{{ $r->date_rdv->format('d/m/Y') }}</td>
                            <td class="small">{{ substr($r->heure_rdv,0,5) }}</td>
                            <td class="small">{{ $r->agence->nom }}</td>
                            <td class="small">{{ Str::limit($r->motif, 30) }}</td>
                            <td><span class="badge bg-{{ $r->statutClass() }}">{{ $r->statutLabel() }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Aucune réservation</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="mt-3">
    <a href="{{ route('admin.clients.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-1"></i>Retour à la liste
    </a>
</div>
@endsection
