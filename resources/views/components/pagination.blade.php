@if ($paginator->hasPages())
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $from = $paginator->firstItem();
        $to = $paginator->lastItem();
        $total = $paginator->total();
    @endphp

    <div
        style="display:flex;align-items:center;justify-content:space-between;padding:0.75rem 1rem;border-top:1px solid #e2e8f0;flex-wrap:wrap;gap:0.5rem;">

        {{-- Info --}}
        <span style="font-size:12.5px;color:#64748b;">
            Menampilkan <strong style="color:#374151;">{{ $from }}–{{ $to }}</strong> dari <strong
                style="color:#374151;">{{ $total }}</strong> data
        </span>

        {{-- Page Buttons --}}
        <div style="display:flex;align-items:center;gap:4px;">

            {{-- Prev --}}
            @if ($paginator->onFirstPage())
                <span
                    style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #e2e8f0;color:#cbd5e1;font-size:13px;cursor:not-allowed;">
                    <i class="bi bi-chevron-left"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
                    style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #e2e8f0;color:#374151;font-size:13px;text-decoration:none;transition:all 0.15s;"
                    onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                    <i class="bi bi-chevron-left"></i>
                </a>
            @endif

            {{-- Page Numbers --}}
            @php
                $start = max(1, $currentPage - 2);
                $end = min($lastPage, $currentPage + 2);
            @endphp

            @if ($start > 1)
                <a href="{{ $paginator->url(1) }}&{{ http_build_query(request()->except('page')) }}"
                    style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #e2e8f0;color:#374151;font-size:13px;font-weight:500;text-decoration:none;transition:all 0.15s;"
                    onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">1</a>
                @if ($start > 2)
                    <span
                        style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;color:#94a3b8;font-size:13px;">…</span>
                @endif
            @endif

            @for ($page = $start; $page <= $end; $page++)
                @if ($page == $currentPage)
                    <span
                        style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;background:#1a56db;color:#fff;font-size:13px;font-weight:600;border:1px solid #1a56db;">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $paginator->url($page) }}&{{ http_build_query(request()->except('page')) }}"
                        style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #e2e8f0;color:#374151;font-size:13px;font-weight:500;text-decoration:none;transition:all 0.15s;"
                        onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                        {{ $page }}
                    </a>
                @endif
            @endfor

            @if ($end < $lastPage)
                @if ($end < $lastPage - 1)
                    <span
                        style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;color:#94a3b8;font-size:13px;">…</span>
                @endif
                <a href="{{ $paginator->url($lastPage) }}&{{ http_build_query(request()->except('page')) }}"
                    style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #e2e8f0;color:#374151;font-size:13px;font-weight:500;text-decoration:none;transition:all 0.15s;"
                    onmouseover="this.style.background='#f1f5f9'"
                    onmouseout="this.style.background='transparent'">{{ $lastPage }}</a>
            @endif

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
                    style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #e2e8f0;color:#374151;font-size:13px;text-decoration:none;transition:all 0.15s;"
                    onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                    <i class="bi bi-chevron-right"></i>
                </a>
            @else
                <span
                    style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #e2e8f0;color:#cbd5e1;font-size:13px;cursor:not-allowed;">
                    <i class="bi bi-chevron-right"></i>
                </span>
            @endif

        </div>
    </div>
@endif