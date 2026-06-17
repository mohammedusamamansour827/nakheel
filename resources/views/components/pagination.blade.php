@if ($paginator->hasPages())
<nav class="nk-pagination mt-4">
    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span class="nk-page-btn disabled"><i class="bi bi-chevron-right"></i></span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="nk-page-btn"><i class="bi bi-chevron-right"></i></a>
    @endif

    {{-- Pages --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <span class="nk-page-btn disabled">{{ $element }}</span>
        @endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="nk-page-btn active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="nk-page-btn">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="nk-page-btn"><i class="bi bi-chevron-left"></i></a>
    @else
        <span class="nk-page-btn disabled"><i class="bi bi-chevron-left"></i></span>
    @endif
</nav>
@endif
