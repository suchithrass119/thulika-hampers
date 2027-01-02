@props(['paginator'])
@if ($paginator->total() > 0)
    <div class="admin-pagination">
        <p>Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} entries</p>
        <div>
            @if ($paginator->onFirstPage())
                <span>Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}">Previous</a>
            @endif
            ·
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}">Next</a>
            @else
                <span>Next</span>
            @endif
        </div>
    </div>
@endif
