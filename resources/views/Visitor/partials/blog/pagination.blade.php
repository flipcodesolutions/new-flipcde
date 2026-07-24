@if ($paginator->hasPages())
    <nav class="bl-pagination" aria-label="Blog pagination">
        @if ($paginator->onFirstPage())
            <span class="bl-pagination__btn bl-pagination__btn--disabled" aria-disabled="true">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="bl-pagination__btn" rel="prev">Previous</a>
        @endif

        <div class="bl-pagination__pages">
            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="bl-pagination__page is-active" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="bl-pagination__page">{{ $page }}</a>
                @endif
            @endforeach
        </div>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="bl-pagination__btn" rel="next">Next</a>
        @else
            <span class="bl-pagination__btn bl-pagination__btn--disabled" aria-disabled="true">Next</span>
        @endif
    </nav>
@endif
