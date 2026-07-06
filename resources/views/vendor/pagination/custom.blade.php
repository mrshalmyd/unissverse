@if ($paginator->hasPages())
    <nav style="display:flex;align-items:center;justify-content:center;gap:6px;padding:16px">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span style="padding:8px 14px;border-radius:8px;border:1px solid var(--border);color:var(--text-dim);font-size:13px;cursor:not-allowed">
                &laquo;
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               style="padding:8px 14px;border-radius:8px;border:1px solid var(--border);color:var(--text-muted);font-size:13px;transition:all 0.15s"
               onmouseover="this.style.background='var(--bg-hover)'"
               onmouseout="this.style.background=''">
                &laquo;
            </a>
        @endif

        {{-- Page numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="padding:8px 10px;color:var(--text-dim);font-size:13px">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span style="padding:8px 14px;border-radius:8px;background:var(--text);color:var(--bg);font-size:13px;font-weight:700">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           style="padding:8px 14px;border-radius:8px;border:1px solid var(--border);color:var(--text-muted);font-size:13px;transition:all 0.15s"
                           onmouseover="this.style.background='var(--bg-hover)'"
                           onmouseout="this.style.background=''">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               style="padding:8px 14px;border-radius:8px;border:1px solid var(--border);color:var(--text-muted);font-size:13px;transition:all 0.15s"
               onmouseover="this.style.background='var(--bg-hover)'"
               onmouseout="this.style.background=''">
                &raquo;
            </a>
        @else
            <span style="padding:8px 14px;border-radius:8px;border:1px solid var(--border);color:var(--text-dim);font-size:13px;cursor:not-allowed">
                &raquo;
            </span>
        @endif
    </nav>
@endif
