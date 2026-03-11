{{--
    ไฟล์: theme-modal.blade.php
    คืออะไร: Modal สำหรับปรับแต่งธีมสีและรูปหัวเรื่องของแบบประเมิน
    ทำไม: ให้ผู้สร้างตั้งค่าสี primary/secondary/third/bgSoft และเลือกรูป head image ได้สะดวก
    การทำงาน: สคริปต์ theme-logic.blade.php จะอ่านค่า input และตั้ง CSS variables ให้ทั้งหน้า
--}}
<div id="themeModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm p-4 sm:p-6">
    <style>
        #themeModal input[type="color"]{
            -webkit-appearance: none;
            appearance: none;
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 9999px;
            padding: 0;
        }
        #themeModal input[type="color"]::-webkit-color-swatch-wrapper{
            padding: 0;
            border-radius: 9999px;
        }
        #themeModal input[type="color"]::-webkit-color-swatch{
            border: none;
            border-radius: 9999px;
        }
        #themeModal #themeHeadImagePreviewImg{
            max-height: 240px;
            width: 100%;
            object-fit: contain;
        }
    </style>
    <div class="bg-white rounded-lg shadow-xl w-full max-w-xl border border-gray-200 overflow-hidden max-h-[90vh] flex flex-col">
        <div class="px-4 sm:px-6 py-3 border-b"
             style="border-color: var(--color-gray-light); background: var(--color-secondary);">
            <h3 class="font-bold text-lg" style="color: var(--color-third);">ปรับแต่งสีแบบประเมิน</h3>
        </div>
        <div class="p-4 sm:p-6 space-y-4 overflow-y-auto"
             style="background: var(--color-secondary); color: var(--color-black)">
            <p class="text-sm">ตั้งค่าสีของแทบและปุ่มให้เหมาะกับแบบประเมินนี้ ค่าเริ่มต้นสีหลักเป็นสีน้ำเงิน</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex items-center justify-between gap-3">
                    <label for="themePrimary" class="text-sm font-medium">สีหลัก (สีปุ่ม)</label>
                    <input type="color" id="themePrimary" value="#1F60E3"
                           class="w-11 h-11 rounded-full cursor-pointer"
                           style="border:1px solid var(--color-black); background: var(--color-secondary);">
                </div>
                <div class="flex items-center justify-between gap-3">
                    <label for="themeSecondary" class="text-sm font-medium">สีพื้น (สีข้อคำถาม)</label>
                    <input type="color" id="themeSecondary" value="#FFFFFF"
                           class="w-11 h-11 rounded-full cursor-pointer"
                           style="border:1px solid var(--color-black); background: var(--color-secondary);">
                </div>
                <div class="flex items-center justify-between gap-3">
                    <label for="themeThird" class="text-sm font-medium">สีเน้น (สีแทบ)</label>
                    <input type="color" id="themeThird" value="#FFBB00"
                           class="w-11 h-11 rounded-full cursor-pointer"
                           style="border:1px solid var(--color-black); background: var(--color-secondary);">
                </div>
                <div class="flex items-center justify-between gap-3 ">
                    <label for="themeBgSoft" class="text-sm font-medium">พื้นหลังอ่อน (สีพื้นหลัง)</label>
                    <input type="color" id="themeBgSoft" value="#EEEEEE"
                           class="w-11 h-11 rounded-full cursor-pointer"
                           style="border:1px solid var(--color-black); background: var(--color-secondary);">
                </div>
            </div>
            <div class="mt-4 space-y-2">
                <label class="text-sm font-medium">รูปหัวเรื่อง (Head Image)</label>
                <div class="flex items-center gap-2">
                    <input type="file" id="themeHeadImageFile" accept="image/*" class="hidden">
                    <button id="themeUploadHeadImageBtn" type="button" class="px-3 py-1.5 rounded text-sm"
                            style="background: var(--color-third); border:1px solid var(--on-third); color: var(--on-third)">อัปโหลด</button>
                    <input type="text" id="themeHeadImageUrl" placeholder="https://..."
                           class="flex-1 rounded px-3 py-2 text-sm focus:outline-none"
                           style="border:1px solid var(--color-black); background: var(--color-secondary); color: var(--color-black)">
                    <button id="themeClearHeadImageBtn" type="button" class="px-3 py-1.5 rounded text-sm"
                            style="background: var(--color-secondary); border:1px solid var(--color-black); color: var(--color-black)">ล้าง</button>
                </div>
                <div id="themeHeadImagePreview" class="mt-2 hidden">
                    <img id="themeHeadImagePreviewImg" class="w-full rounded border border-gray-200" alt="">
                </div>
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
