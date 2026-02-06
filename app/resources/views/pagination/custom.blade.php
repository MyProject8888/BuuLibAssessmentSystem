@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();

        // สร้างรายการหน้าที่จะแสดง: หน้าแรก, หน้าสุดท้าย, และ ±1 รอบหน้าปัจจุบัน
        $pages = collect();
        $pages->push(1);
        for ($i = max(2, $current - 1); $i <= min($last - 1, $current + 1); $i++) {
            $pages->push($i);
        }
        if ($last > 1) $pages->push($last);
        $pages = $pages->unique()->sort()->values();
    @endphp
    <div class="flex items-center gap-2 text-sm">
        <ul class="flex flex-wrap -space-x-px">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li>
                    <span class="flex items-center justify-center text-gray-400 bg-neutral-secondary-medium border border-default-medium shadow-xs font-medium leading-5 rounded-s-base text-sm px-3 h-9 cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" class="ajax-filter flex items-center justify-center text-body bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading shadow-xs font-medium leading-5 rounded-s-base text-sm px-3 h-9 focus:outline-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                </li>
            @endif

            {{-- Page Numbers --}}
            @foreach ($pages as $idx => $page)
                {{-- "..." separator เมื่อมีช่องว่างระหว่างหน้า --}}
                @if ($idx > 0 && $page - $pages[$idx - 1] > 1)
                    <li>
                        <span class="flex items-center justify-center text-gray-400 bg-neutral-secondary-medium border border-default-medium shadow-xs font-medium leading-5 text-sm w-9 h-9">…</span>
                    </li>
                @endif

                @if ($page == $current)
                    <li>
                        <span aria-current="page" class="flex items-center justify-center text-fg-brand bg-neutral-tertiary-medium box-border border border-default-medium hover:text-fg-brand font-medium text-sm w-9 h-9 focus:outline-none">{{ $page }}</span>
                    </li>
                @else
                    <li>
                        <a href="{{ $paginator->url($page) }}" class="ajax-filter flex items-center justify-center text-body bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading shadow-xs font-medium leading-5 text-sm w-9 h-9 focus:outline-none">{{ $page }}</a>
                    </li>
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" class="ajax-filter flex items-center justify-center text-body bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading shadow-xs font-medium leading-5 rounded-e-base text-sm px-3 h-9 focus:outline-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </li>
            @else
                <li>
                    <span class="flex items-center justify-center text-gray-400 bg-neutral-secondary-medium border border-default-medium shadow-xs font-medium leading-5 rounded-e-base text-sm px-3 h-9 cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </span>
                </li>
            @endif
        </ul>

        {{-- Go-to-page input (แสดงเฉพาะเมื่อมีมากกว่า 4 หน้า) --}}
        @if ($last > 4)
            <form class="flex items-center gap-1.5 ml-1" onsubmit="event.preventDefault(); var p=parseInt(this.querySelector('input').value); if(p>=1&&p<={{ $last }}){ var params=new URLSearchParams(window.location.search); params.set('page',p); var url=window.location.pathname+'?'+params.toString(); if(typeof fetchAndReplace==='function'){fetchAndReplace(url,true)}else{window.location.href=url} }">
                <span class="text-gray-500 text-xs whitespace-nowrap">ไปหน้า</span>
                <input type="number" min="1" max="{{ $last }}" placeholder="{{ $current }}" class="w-14 h-9 text-center text-sm border border-default-medium rounded-base bg-neutral-secondary-medium focus:ring-brand focus:border-brand shadow-xs">
                <button type="submit" class="flex items-center justify-center h-9 px-2 text-body bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading rounded-base shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </form>
        @endif
    </div>
@endif
