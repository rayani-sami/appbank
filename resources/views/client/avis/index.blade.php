@extends('layouts.dashboard')
@section('title','Mes Avis')
@section('breadcrumb')
    <li class="breadcrumb-item active">Mes avis</li>
@endsection
@section('content')
<h4 class="fw-bold mb-4">Mes Avis</h4>

<div class="row g-4">
    <!-- Formulaire nouvel avis -->
    <div class="col-lg-4">
        <div class="card bh-card p-4">
            <h6 class="fw-bold mb-3"><i class="fa fa-star me-2 text-warning"></i>Donner un avis</h6>
            <form method="POST" action="{{ route('client.avis.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Offre concernée</label>
                    <select name="offre_id" class="form-select form-select-sm">
                        <option value="">— Général BH Bank —</option>
                        @foreach($offres as $offre)
                        <option value="{{ $offre->id }}">{{ Str::limit($offre->titre, 35) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Note *</label>
                    <div class="d-flex gap-2 fs-4">
                        @for($i=1; $i<=5; $i++)
                        <label style="cursor:pointer" title="{{ $i }} étoile(s)">
                            <input type="radio" name="note" value="{{ $i }}" class="d-none" {{ old('note')==$i ? 'checked':'' }} required>
                            <i class="fa fa-star star-icon" data-val="{{ $i }}" style="color:#ddd;transition:color .15s"></i>
                        </label>
                        @endfor
                    </div>
                    @error('note')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Commentaire *</label>
                    <textarea name="commentaire" class="form-control @error('commentaire') is-invalid @enderror"
                        rows="4" placeholder="Partagez votre expérience..." required minlength="10">{{ old('commentaire') }}</textarea>
                    @error('commentaire')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-bh-primary w-100">
                    <i class="fa fa-paper-plane me-1"></i>Publier mon avis
                </button>
            </form>
        </div>
    </div>

    <!-- Liste avis -->
    <div class="col-lg-8">
        @forelse($avis as $av)
        <div class="card bh-card mb-3">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="bh-stars mb-1">
                            @for($i=1;$i<=5;$i++)
                            <i class="fa fa-star{{ $i <= $av->note ? '' : '-o' }}"></i>
                            @endfor
                            <span class="text-muted small ms-1">({{ $av->note }}/5)</span>
                        </div>
                        @if($av->offre)
                        <div class="small text-muted"><i class="fa fa-tag me-1"></i>{{ $av->offre->titre }}</div>
                        @else
                        <div class="small text-muted"><i class="fa fa-bank me-1"></i>Avis général</div>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted small">{{ $av->created_at->diffForHumans() }}</span>
                        <a href="{{ route('client.avis.edit', $av) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fa fa-edit"></i>
                        </a>
                    </div>
                </div>
                <p class="mb-0 small">{{ $av->commentaire }}</p>
            </div>
        </div>
        @empty
        <div class="text-center py-5 text-muted">
            <i class="fa fa-star fa-3x mb-3 d-block" style="color:#ddd"></i>
            <p>Vous n'avez pas encore donné d'avis.</p>
        </div>
        @endforelse
        @if($avis->hasPages())
        <div>{{ $avis->links() }}</div>
        @endif
    </div>
</div>

@push('scripts')
<script>
// Star rating interactive
document.querySelectorAll('.star-icon').forEach(function(star) {
    star.addEventListener('mouseover', function() {
        var val = parseInt(this.dataset.val);
        document.querySelectorAll('.star-icon').forEach(function(s) {
            s.style.color = parseInt(s.dataset.val) <= val ? 'var(--bh-gold)' : '#ddd';
        });
    });
    star.addEventListener('click', function() {
        var val = parseInt(this.dataset.val);
        document.querySelectorAll('input[name="note"]').forEach(function(inp) {
            inp.checked = parseInt(inp.value) === val;
        });
    });
    star.parentElement.parentElement.addEventListener('mouseleave', function() {
        var checked = document.querySelector('input[name="note"]:checked');
        var val = checked ? parseInt(checked.value) : 0;
        document.querySelectorAll('.star-icon').forEach(function(s) {
            s.style.color = parseInt(s.dataset.val) <= val ? 'var(--bh-gold)' : '#ddd';
        });
    });
});
</script>
@endpush
@endsection
