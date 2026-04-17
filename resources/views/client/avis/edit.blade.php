@extends('layouts.dashboard')
@section('title','Modifier Avis')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('client.avis.index') }}">Mes avis</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card bh-card p-4">
            <h5 class="fw-bold mb-4"><i class="fa fa-star me-2 text-warning"></i>Modifier mon avis</h5>
            <form method="POST" action="{{ route('client.avis.update', $avi) }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Note *</label>
                    <div class="d-flex gap-2 fs-3">
                        @for($i=1; $i<=5; $i++)
                        <label style="cursor:pointer">
                            <input type="radio" name="note" value="{{ $i }}" class="d-none" {{ $avi->note==$i ? 'checked':'' }}>
                            <i class="fa fa-star star-icon" data-val="{{ $i }}" style="color:{{ $i <= $avi->note ? 'var(--bh-gold)' : '#ddd' }};transition:color .15s"></i>
                        </label>
                        @endfor
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Commentaire *</label>
                    <textarea name="commentaire" class="form-control" rows="4" required minlength="10">{{ old('commentaire', $avi->commentaire) }}</textarea>
                    @error('commentaire')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-bh-primary px-4"><i class="fa fa-save me-1"></i>Enregistrer</button>
                    <a href="{{ route('client.avis.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.querySelectorAll('.star-icon').forEach(function(star) {
    star.addEventListener('mouseover', function() {
        var val = parseInt(this.dataset.val);
        document.querySelectorAll('.star-icon').forEach(function(s) {
            s.style.color = parseInt(s.dataset.val) <= val ? 'var(--bh-gold)' : '#ddd';
        });
    });
    star.addEventListener('click', function() {
        var val = parseInt(this.dataset.val);
        document.querySelectorAll('input[name="note"]').forEach(function(inp) { inp.checked = parseInt(inp.value) === val; });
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
