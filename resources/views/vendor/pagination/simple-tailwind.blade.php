@if ($paginator->hasPages())
    <nav aria-label="{{ __('Pagination Navigation') }}">
        <div class="join" role="group" aria-label="{{ __('Pagination Navigation') }}">
            @if ($paginator->onFirstPage())
                <button type="button" class="join-item btn" disabled aria-label="{{ __('pagination.previous') }}">
                    {!! __('pagination.previous') !!}
                </button>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="join-item btn" aria-label="{{ __('pagination.previous') }}">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="join-item btn" aria-label="{{ __('pagination.next') }}">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <button type="button" class="join-item btn" disabled aria-label="{{ __('pagination.next') }}">
                    {!! __('pagination.next') !!}
                </button>
            @endif
        </div>
    </nav>
@endif
