@if ($paginator->hasPages())
<div class="pagination">
  <span>Mostrando {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ $paginator->total() }} registro(s)</span>
  <div class="pagination-controls">
    @if ($paginator->onFirstPage())
      <button type="button" disabled>‹</button>
    @else
      <a href="{{ $paginator->previousPageUrl() }}">‹</a>
    @endif
    <button type="button" disabled>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</button>
    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}">›</a>
    @else
      <button type="button" disabled>›</button>
    @endif
  </div>
</div>
@endif
