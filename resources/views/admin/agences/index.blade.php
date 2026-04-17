@extends('layouts.dashboard')
@section('title','Gestion Agences')
@section('breadcrumb')
    <li class="breadcrumb-item active">Agences</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Gestion des Agences</h4>
    <a href="{{ route('admin.agences.create') }}" class="btn btn-bh-primary"><i class="fa fa-plus me-1"></i>Nouvelle agence</a>
</div>
<div class="card bh-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Agence</th><th>Ville</th><th>Téléphone</th><th>Horaires</th><th>RDV</th><th>Statut</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($agences as $agence)
                <tr>
                    <td>
                        <div class="fw-semibold small">{{ $agence->nom }}</div>
                        <div class="text-muted" style="font-size:11px">{{ $agence->adresse }}</div>
                    </td>
                    <td class="small">{{ $agence->ville }}</td>
                    <td class="small">{{ $agence->telephone ?? '—' }}</td>
                    <td class="small">{{ substr($agence->heure_ouverture,0,5) }} – {{ substr($agence->heure_fermeture,0,5) }}</td>
                    <td><span class="badge bg-info-subtle text-info">{{ $agence->reservations_count }}</span></td>
                    <td><span class="badge bg-{{ $agence->est_active ? 'success' : 'secondary' }}">{{ $agence->est_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.agences.edit', $agence) }}" class="btn btn-sm btn-outline-secondary"><i class="fa fa-edit"></i></a>
                        <form action="{{ route('admin.agences.destroy', $agence) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer cette agence ?"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Aucune agence</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
