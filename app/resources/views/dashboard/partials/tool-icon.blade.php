{{--
    ไอคอน SVG ของ Tool Type แต่ละชนิด (ใช้ใน partials/tool-card)
    $key : radio|rating|boolean|checkbox|select|ranking
    $cls : คลาสสีของไอคอน เช่น 'text-blue-500'
    หมายเหตุ: class .tool-icon-svg จำเป็นต่อ subdashboard.js (เปลี่ยนสีตอน active)
--}}
@php $cls = $cls ?? ''; @endphp
@switch($key)
    @case('radio')
        <svg class="tool-icon-svg w-6 h-6 {{ $cls }} transition-colors duration-200"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <circle cx="12" cy="12" r="9" stroke-width="2"/>
            <circle cx="12" cy="12" r="4" fill="currentColor" stroke="none"/>
        </svg>
        @break

    @case('rating')
        <svg class="tool-icon-svg w-6 h-6 {{ $cls }} transition-colors duration-200"
             fill="currentColor" viewBox="0 0 24 24">
            <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02
                             12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/>
        </svg>
        @break

    @case('boolean')
        <svg class="tool-icon-svg w-6 h-6 {{ $cls }} transition-colors duration-200"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <circle cx="12" cy="12" r="9" stroke-width="2"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12l3 3 5-5"/>
        </svg>
        @break

    @case('checkbox')
        <svg class="tool-icon-svg w-6 h-6 {{ $cls }} transition-colors duration-200"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <rect x="4" y="4" width="16" height="16" rx="2.5" stroke-width="2"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12l3 3 5-5"/>
        </svg>
        @break

    @case('select')
        <svg class="tool-icon-svg w-6 h-6 {{ $cls }} transition-colors duration-200"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h10"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 13l3 3-3 3"/>
        </svg>
        @break

    @case('ranking')
        <svg class="tool-icon-svg w-6 h-6 {{ $cls }} transition-colors duration-200"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18M3 10h14M3 14h10M3 18h6"/>
        </svg>
        @break

    @case('text')
        <svg class="tool-icon-svg w-6 h-6 {{ $cls }} transition-colors duration-200"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10"/>
        </svg>
        @break
@endswitch
