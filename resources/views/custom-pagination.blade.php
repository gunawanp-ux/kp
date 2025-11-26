@if ($paginator->hasPages())
    <div class="pagination" style="display: flex; justify-content: center; align-items: center; gap: 5px; margin-top: 20px;">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="page-link" style="padding: 8px 12px; border: 1px solid var(--border-light); color: #6c757d; border-radius: var(--border-radius); background: #f8f9fa;">‹</span>
        @else
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" style="padding: 8px 12px; border: 1px solid var(--border-light); color: var(--primary-blue); text-decoration: none; border-radius: var(--border-radius);">‹</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="page-link" style="padding: 8px 12px; border: 1px solid var(--border-light); color: #6c757d; border-radius: var(--border-radius); background: #f8f9fa;">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-link active" style="padding: 8px 12px; border: 1px solid var(--primary-blue); color: white; border-radius: var(--border-radius); background: var(--primary-blue);">{{ $page }}</span>
                    @else
                        <a class="page-link" href="{{ $url }}" style="padding: 8px 12px; border: 1px solid var(--border-light); color: var(--primary-blue); text-decoration: none; border-radius: var(--border-radius);">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" style="padding: 8px 12px; border: 1px solid var(--border-light); color: var(--primary-blue); text-decoration: none; border-radius: var(--border-radius);">›</a>
        @else
            <span class="page-link" style="padding: 8px 12px; border: 1px solid var(--border-light); color: #6c757d; border-radius: var(--border-radius); background: #f8f9fa;">›</span>
        @endif
    </div>

    <div style="text-align: center; margin-top: 10px; color: var(--text-secondary); font-size: 14px;">
        Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }} hasil
    </div>
@endif
