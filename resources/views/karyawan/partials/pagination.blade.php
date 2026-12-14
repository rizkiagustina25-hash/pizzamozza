@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Navigasi halaman">

        <div class="pagination-info">
            Menampilkan {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }}
            dari {{ $paginator->total() }} data
        </div>

        <ul class="pagination-list">

            {{-- SEBELUMNYA --}}
            <li>
                @if ($paginator->onFirstPage())
                    <span class="page-link disabled" aria-disabled="true">
                        <i class="bi bi-chevron-left"></i>
                    </span>
                @else
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                       aria-label="Halaman sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                @endif
            </li>

            {{-- NOMOR HALAMAN --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="page-link disabled">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span class="page-link active" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            {{-- SELANJUTNYA --}}
            <li>
                @if ($paginator->hasMorePages())
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"
                       aria-label="Halaman berikutnya">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @else
                    <span class="page-link disabled" aria-disabled="true">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                @endif
            </li>

        </ul>
    </nav>
@endif
