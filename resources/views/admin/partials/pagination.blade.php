@if ($paginator->hasPages())
    <nav class="admin-pagination" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="admin-page-disabled">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="admin-page-link">Previous</a>
        @endif

        <span class="admin-page-info">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }} · {{ $paginator->total() }} total</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="admin-page-link">Next</a>
        @else
            <span class="admin-page-disabled">Next</span>
        @endif
    </nav>
@endif
