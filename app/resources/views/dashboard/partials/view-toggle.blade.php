{{--
    Group / List view toggle — ใช้ซ้ำ 2 ที่: header (§1) และ results (§4)
    ทุกปุ่มใช้ class .view-toggle-btn + data-view-mode ร่วมกัน คุมด้วย initViewToggle() ใน subdashboard.js
    $ctx : 'dark' (บน header พื้นเข้ม) | 'light' (บนพื้นขาว)
--}}
@php $ctx = $ctx ?? 'dark'; @endphp
<div class="flex items-center gap-1.5">
    <button type="button" data-view-mode="group" data-view-ctx="{{ $ctx }}"
            class="view-toggle-btn flex items-center gap-1.5 px-3 py-1.5 rounded-lg
                   text-xs font-semibold transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
        </svg>
        Group
    </button>
    <button type="button" data-view-mode="list" data-view-ctx="{{ $ctx }}"
            class="view-toggle-btn flex items-center gap-1.5 px-3 py-1.5 rounded-lg
                   text-xs font-semibold transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="6"  x2="21" y2="6"/>
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
        List
    </button>
</div>
