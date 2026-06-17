{{--
╔══════════════════════════════════════════════════════════════════════╗
║  OPTION WARNING MODAL — กล่องแจ้งเตือน "จำนวนตัวเลือกไม่เท่ากัน"     ║
║  ────────────────────────────────────────────────────────────────   ║
║  popup ที่เด้งเตือนตอนกด "ดูผลลัพธ์" ในโหมด Group แล้วคำถามที่เลือก  ║
║  มีจำนวนตัวเลือกไม่เท่ากัน จึงรวมเป็นกราฟ Stacked Bar เดียวไม่ได้    ║
║  (รวม/หาค่าเฉลี่ยข้ามจำนวนตัวเลือกที่ต่างกันไม่ได้)                  ║
║                                                                      ║
║  ควบคุมด้วย public/js/subdashboard.js:                              ║
║    • showOptionWarning()  เปิด + เติมรายละเอียดลง #option-warning-detail ║
║    • closeOptionWarning() ปิด                                        ║
╚══════════════════════════════════════════════════════════════════════╝
--}}
<div id="option-warning-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">

    {{-- พื้นหลังมืด (คลิกเพื่อปิด) --}}
    <div id="option-warning-backdrop" class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>

    {{-- กล่อง — เริ่มที่ scale .95 / opacity 0 แล้ว animate เข้าโดย JS --}}
    <div id="option-warning-card"
         class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl ring-1 ring-black/10 overflow-hidden"
         style="transform:scale(.95);opacity:0;transition:transform .2s ease, opacity .2s ease;">

        {{-- แถบสีไล่เฉด warning ด้านบน --}}
        <div style="height:6px;background:linear-gradient(90deg,#f59e0b 0%,#ef4444 100%);"></div>

        <div class="p-6 text-center">

            {{-- ไอคอนเตือน (สามเหลี่ยม) --}}
            <div class="mx-auto mb-4 w-16 h-16 rounded-full flex items-center justify-center"
                 style="background:#fef3c7;">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="#f59e0b" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94
                             a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/>
                </svg>
            </div>

            {{-- หัวข้อ + คำอธิบาย --}}
            <h3 class="text-lg font-bold text-gray-900 mb-2">ไม่สามารถแสดงกราฟรวมได้</h3>
            <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                คำถามที่เลือกมี
                <span class="font-semibold text-gray-800">จำนวนตัวเลือกไม่เท่ากัน</span>
                จึงไม่สามารถนำมาคำนวณค่าเฉลี่ยและรวมเป็นกราฟ Stacked Bar เดียวกันได้
            </p>

            {{-- รายละเอียดกลุ่มจำนวนตัวเลือกที่ไม่ตรงกัน (เติมด้วย JS) --}}
            <div id="option-warning-detail" class="text-left bg-gray-50 rounded-xl p-4 mb-5 space-y-2"></div>

            <p class="text-xs text-gray-400 mb-5">
                เลือกเฉพาะคำถามที่มี “จำนวนตัวเลือกเท่ากัน” หรือสลับไปโหมด “List” เพื่อดูกราฟรายข้อ
            </p>

            {{-- ปุ่มปิด --}}
            <button type="button" id="option-warning-close"
                    class="w-full py-2.5 rounded-lg text-white font-semibold text-sm transition-colors"
                    style="background:#f59e0b;"
                    onmouseover="this.style.background='#d97706'"
                    onmouseout="this.style.background='#f59e0b'">
                เข้าใจแล้ว
            </button>
        </div>
    </div>
</div>
