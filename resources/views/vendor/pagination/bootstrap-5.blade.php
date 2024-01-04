@if ($paginator->hasPages())
    <nav class="w-100 d-flex justify-content-center">
        <ul class="pagination">
            @if (!$paginator->onFirstPage())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            @endif
            @if ($paginator->currentPage() > 3)
                <li class="page-item"><a class="page-link" href="{{ $paginator->url(1) }}">1</a></li>
            @endif

            @if ($paginator->currentPage() > 4)
                <li class="page-item"><a class="page-link" href="javascript:void(0)">.....</a></li>
            @endif

            @foreach (range(1, $paginator->lastPage()) as $i)
                @if ($i >= $paginator->currentPage() - 2 && $i <= $paginator->currentPage() + 2)
                    @if ($i == $paginator->currentPage())
                        <li class="page-item">
                            <a class="page-link active" href="javascript:void(0)">
                                {{ $i }}
                            </a>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->url($i) }}">
                                {{ $i }}
                            </a>
                        </li>
                    @endif
                @endif
            @endforeach

            @if ($paginator->currentPage() < $paginator->lastPage() - 3)
                <li>
                    <a href="javascript:void(0)">
                        ...
                    </a>
                </li>
            @endif

            @if ($paginator->currentPage() < $paginator->lastPage() - 2)
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url($paginator->lastPage()) }}">
                        {{ $paginator->lastPage() }}
                    </a>
                </li>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            @endif
        </ul>
    </nav>
@endif
