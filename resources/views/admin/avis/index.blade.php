@extends('layouts.dashboard')
@section('title','Gestion des Avis')
@section('breadcrumb')
    <li class="breadcrumb-item active">Avis clients</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Avis Clients</h4>
        <p class="text-muted small mb-0">{{ $avis->total() }} avis au total</p>
    </div>
</div>

<div class="card bh-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Client</th>
                    <th>Offre</th>
                    <th>Note</th>
                    <th>Commentaire</th>
                    <th>Date</th>
                    <th>Visibilité</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($avis as $av)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bh-avatar-sm">{{ strtoupper(substr($av->client->prenom,0,1)) }}</div>
                            <div class="small fw-semibold">{{ $av->client->nom_complet }}</div>
                        </div>
                    </td>
                    <td class="small">{{ $av->offre ? Str::limit($av->offre->titre,30) : '<span class="text-muted">Général</span>' }}</td>
                    <td>
                        <span class="bh-stars small">
                            @for($i=1;$i<=5;$i++)
                                <i class="fa fa-star{{ $i<=$av->note?'':'-o' }}"></i>
                            @endfor
                        </span>
                    </td>
                    <td class="small">{{ Str::limit($av->commentaire, 50) }}</td>
                    <td class="small text-muted">{{ $av->created_at->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge bg-{{ $av->est_visible ? 'success' : 'secondary' }}">
                            {{ $av->est_visible ? 'Visible' : 'Masqué' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <form action="{{ route('admin.avis.toggle', $av) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-{{ $av->est_visible ? 'warning' : 'success' }}" title="{{ $av->est_visible ? 'Masquer' : 'Afficher' }}">
                                <i class="fa fa-{{ $av->est_visible ? 'eye-slash' : 'eye' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('admin.avis.destroy', $av) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" data-confirm="Supprimer cet avis ?">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="fa fa-star fa-2x mb-2 d-block" style="color:#ddd"></i>
                        Aucun avis
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($avis->hasPages())
    <div class="card-footer bg-white">{{ $avis->links() }}</div>
    @endif
</div>
@endsection
