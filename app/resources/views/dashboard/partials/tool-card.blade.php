{{--
    Tool Type card (§2 filter panel) — วนซ้ำ 6 ชนิดจาก $toolDefs
    JS (subdashboard.js) พึ่งพา: .tool-card, data-key, data-color, data-color-light,
    .tool-icon-wrap, .tool-icon-svg, .tool-label และ attribute disabled เมื่อ count = 0
    $key  : radio|rating|boolean|checkbox|select|ranking
    $card : ['label','types'=>[],'count','color','light','hover','iconBg','iconText']
--}}
@php $disabled = ($card['count'] ?? 0) === 0; @endphp
<button type="button"
        class="tool-card flex flex-col items-center gap-2 p-3 rounded-xl border-2
               border-transparent select-none transition-all duration-200
               {{ $disabled ? 'opacity-40 cursor-not-allowed bg-gray-50' : 'bg-gray-50 cursor-pointer '.$card['hover'] }}"
        data-key="{{ $key }}" data-types="{{ implode(',', $card['types']) }}"
        data-color="{{ $card['color'] }}" data-color-light="{{ $card['light'] }}"
        {{ $disabled ? 'disabled' : '' }}>
    <div class="tool-icon-wrap w-12 h-12 rounded-xl flex items-center justify-center {{ $card['iconBg'] }} transition-all duration-200">
        @include('dashboard.partials.tool-icon', ['key' => $key, 'cls' => $card['iconText']])
    </div>
    <span class="tool-label text-xs font-bold text-gray-700">{{ $card['label'] }}</span>
    <span class="text-xs text-gray-400">{{ $card['count'] }} ข้อ</span>
</button>
