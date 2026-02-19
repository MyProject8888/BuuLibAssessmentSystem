<div id="themeModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm p-4 sm:p-6">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-xl border border-gray-200 overflow-hidden">
        <div class="px-4 sm:px-6 py-3 border-b"
             style="border-color: var(--color-gray-light); background: var(--color-secondary);">
            <h3 class="font-bold text-lg" style="color: var(--color-third);">ปรับแต่งสีแบบประเมิน</h3>
        </div>
        <div class="p-4 sm:p-6 space-y-4"
             style="background: var(--color-secondary); color: var(--color-black)">
            <p class="text-sm">ตั้งค่าสีของแทบและปุ่มให้เหมาะกับแบบประเมินนี้ ค่าเริ่มต้นสีหลักเป็นสีน้ำเงิน</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex items-center justify-between gap-3">
                    <label for="themePrimary" class="text-sm font-medium">สีหลัก (Primary)</label>
                    <input type="color" id="themePrimary" value="#1F60E3"
                           class="w-16 h-10 rounded cursor-pointer"
                           style="border:1px solid var(--color-black); background: var(--color-secondary);">
                </div>
                <div class="flex items-center justify-between gap-3">
                    <label for="themeSecondary" class="text-sm font-medium">สีพื้น (Secondary)</label>
                    <input type="color" id="themeSecondary" value="#FFFFFF"
                           class="w-16 h-10 rounded cursor-pointer"
                           style="border:1px solid var(--color-black); background: var(--color-secondary);">
                </div>
                <div class="flex items-center justify-between gap-3">
                    <label for="themeThird" class="text-sm font-medium">สีเน้น (Third)</label>
                    <input type="color" id="themeThird" value="#FFBB00"
                           class="w-16 h-10 rounded cursor-pointer"
                           style="border:1px solid var(--color-black); background: var(--color-secondary);">
                </div>
                <div class="flex items-center justify-between gap-3">
                    <label for="themeBgSoft" class="text-sm font-medium">พื้นหลังอ่อน (Bg Soft)</label>
                    <input type="color" id="themeBgSoft" value="#EEEEEE"
                           class="w-16 h-10 rounded cursor-pointer"
                           style="border:1px solid var(--color-black); background: var(--color-secondary);">
                </div>
            </div>
            <div class="rounded-md p-3 mt-2 border"
                 style="border-color: var(--color-gray-light); background: var(--bg-soft);">
                <div class="flex items-center gap-2 mb-3">
                    <span class="px-2 py-1 rounded text-xs" style="background-color: var(--color-third); color: var(--on-third)">ตัวอย่างแทบ</span>
                    <span class="px-2 py-1 rounded text-xs" style="background-color: var(--color-primary); color: var(--on-primary)">Primary</span>
                    <span class="px-2 py-1 rounded text-black text-xs" style="background-color: var(--color-secondary); border:1px solid var(--color-black)">Secondary</span>
                </div>
                <button type="button" class="px-3 py-2 rounded font-medium"
                        style="background: var(--color-primary); border:1px solid var(--on-primary); color: var(--on-primary)">
                    ตัวอย่างปุ่ม
                </button>
            </div>
        </div>
        <div class="px-4 sm:px-6 py-3 border-t flex justify-end gap-2"
             style="border-color: var(--color-gray-light); background: var(--color-secondary);">
            <button id="resetThemeBtn" type="button"
                    class="px-3 py-1.5 rounded text-sm"
                    style="border:1px solid var(--color-black); background: var(--color-secondary); color: var(--color-black)">
                รีเซ็ตค่าเริ่มต้น
            </button>
            <button id="closeThemeModal" type="button"
                    class="px-3 py-1.5 rounded text-sm"
                    style="background: var(--color-third); border:1px solid var(--color-black); color: var(--color-secondary)">
                ปิด
            </button>
        </div>
    </div>
</div>
