@if ($paginator->hasPages())
    <nav class="mt-8 flex justify-center px-2" aria-label="Paginação">
        <ul class="inline-flex max-w-full flex-wrap items-center justify-center gap-1.5 sm:gap-2">
            @if ($paginator->onFirstPage())
                <li><span class="dh-page-btn-disabled" aria-disabled="true">‹</span></li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" class="dh-page-btn" rel="prev" aria-label="Anterior">‹</a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="dh-page-btn-disabled">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @php
                            $currentPage = $paginator->currentPage();
                            $lastPage = $paginator->lastPage();
                            $showOnMobile = abs($page - $currentPage) <= 1
                                || $page == 1
                                || $page == $lastPage;
                        @endphp
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span class="dh-page-btn-active" aria-current="page">{{ $page }}</span>
                            </li>
                        @else
                            <li class="{{ $showOnMobile ? '' : 'hidden sm:inline-flex' }}">
                                <a href="{{ $url }}" class="dh-page-btn">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" class="dh-page-btn" rel="next" aria-label="Próxima">›</a>
                </li>
            @else
                <li><span class="dh-page-btn-disabled" aria-disabled="true">›</span></li>
            @endif
        </ul>
    </nav>
@endif
