@if ($paginator->hasPages())
<div class="pg-nav">
    @if ($paginator->onFirstPage())<span class="muted">‹ Sebelumnya</span>@else<a href="{{ $paginator->previousPageUrl() }}">‹ Sebelumnya</a>@endif
    <span class="muted">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
    @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">Berikutnya ›</a>@else<span class="muted">Berikutnya ›</span>@endif
</div>
@endif
