{{-- Right Sidebar: Properties --}}
<aside id="propertiesSidebar" class="w-80 bg-white border-l border-gray-200 flex-col shrink-0 shadow-[-2px_0_5px_-2px_rgba(0,0,0,0.1)] z-20 hidden lg:flex fixed lg:static inset-y-0 right-0 top-20 lg:top-auto h-[calc(100vh-5rem)] lg:h-auto">
    <div class="flex border-b border-gray-200">
        <button class="flex-1 py-3 text-sm font-semibold text-gray-800 border-b-2 border-blue-600 bg-blue-50/50 cursor-pointer">
            General
            <div class="text-[10px] font-normal text-gray-500">ทำเครื่องหมาย</div>
        </button>
    </div>

    <div class="p-4 border-b border-gray-100">
        <div class="relative">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
            <input id="propSearch" type="text" placeholder="พิมพ์เพื่อค้นหา..."
                class="w-full pl-9 pr-3 py-2 bg-gray-100 border-none rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
        </div>
    </div>

    <div id="propertiesPanel" class="flex-1 overflow-y-auto p-5 hidden">
        <div class="space-y-6">
            {{-- Common Fields --}}
            <div class="space-y-1">
                <label class="block text-xs font-semibold text-gray-700">ชื่อคำถาม</label>
                <input type="text" id="propId"
                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded text-sm text-gray-500"
                    readonly>
                <p class="text-[10px] text-gray-400">ทำเครื่องหมาย</p>
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-gray-700">หัวข้อคำถาม</label>
                <div class="bg-gray-50 p-2 rounded border border-gray-200">
                    <input type="text" id="propLabel"
                        class="w-full bg-transparent border-none text-sm focus:ring-0 p-0"
                        placeholder="ใส่หัวข้อคำถาม">
                </div>
                <p class="text-[10px] text-gray-400">ให้คะแนนชาไข่มุก</p>
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-semibold text-gray-700">รายละเอียดคำถาม</label>
                <div id="propPlaceholderGroup" class="bg-gray-50 p-2 rounded border border-gray-200">
                    <textarea id="propPlaceholder" rows="2"
                        class="w-full bg-transparent border-none text-sm focus:ring-0 p-0 resize-none" placeholder="คำอธิบายเพิ่มเติม"></textarea>
                </div>
                <p class="text-[10px] text-gray-400">หวานเจี๊ยบ</p>
            </div>

            {{-- Options (Dynamic) --}}
            <div id="optionsGroup" class="hidden space-y-2">
                <label class="block text-xs font-semibold text-gray-700">ตัวเลือก</label>
                <div id="optionsList" class="space-y-2"></div>
                <div class="flex">
                    <button id="addOptionBtn" type="button"
                        class="px-3 py-2 bg-white border border-gray-300 text-sm rounded-md text-blue-600 hover:bg-blue-50">+
                        เพิ่มตัวเลือก</button>
                </div>
            </div>

            {{-- Rating controls --}}
            <div id="ratingGroup" class="hidden space-y-2">
                <label class="block text-xs font-semibold text-gray-700">Rating Scale</label>

                <div class="grid grid-cols-3 gap-3 items-center">
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-gray-600">Start</label>
                        <input id="propRatingStart" type="number" min="1" value="1"
                            class="w-full px-2 py-1 bg-white border border-gray-200 rounded text-sm text-gray-700">
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-gray-600">Count</label>
                        <div class="flex items-center gap-2">
                            <input id="propRatingCount" type="number" min="1" max="6" value="5"
                                class="w-20 px-2 py-1 bg-white border border-gray-200 rounded text-sm text-gray-700">
                            <!-- <div class="flex gap-1">
                                <button id="ratingDecrease" type="button"
                                    class="w-8 h-8 flex items-center justify-center bg-white border border-gray-300 rounded text-sm text-gray-700">-</button>
                                <button id="ratingIncrease" type="button"
                                    class="w-8 h-8 flex items-center justify-center bg-white border border-gray-300 rounded text-sm text-gray-700">+</button>
                            </div> -->
                        </div>
                    </div>

                    <div class="text-right">
                        <label class="text-xs font-semibold text-gray-600">Max</label>
                        <div class="text-sm font-medium text-gray-700"> <span id="propRatingMax">5</span></div>
                    </div>
                </div>

                <p class="text-xs text-gray-400 mt-2">กำหนดจำนวนตัวเลือกได้สูงสุด 6 ตัว — Max = Start + Count - 1</p>
            </div>

            {{-- Slider controls --}}
            <div id="sliderGroup" class="hidden space-y-3">
                <label class="block text-xs font-semibold text-gray-700">Slider Settings</label>
                <div class="flex items-center gap-3">
                    <div class="text-sm text-gray-700">Min: <span id="propSliderMin">0</span></div>
                    <button id="sliderMinDecrease" type="button"
                        class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">-</button>
                    <button id="sliderMinIncrease" type="button"
                        class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">+</button>
                </div>
                <div class="flex items-center gap-3">
                    <div class="text-sm text-gray-700">Max: <span id="propSliderMax">100</span></div>
                    <button id="sliderMaxDecrease" type="button"
                        class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">-</button>
                    <button id="sliderMaxIncrease" type="button"
                        class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">+</button>
                </div>
                <div class="flex items-center gap-3">
                    <div class="text-sm text-gray-700">Step: <span id="propSliderStep">1</span></div>
                    <button id="sliderStepDecrease" type="button"
                        class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">-</button>
                    <button id="sliderStepIncrease" type="button"
                        class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">+</button>
                </div>
                <p class="text-xs text-gray-400">ปรับค่าต่ำสุด สูงสุด และขั้นตอนของ Slider</p>
            </div>

            {{-- Image upload --}}
            <div id="imageUploadGroup" class="hidden space-y-2">
                <label class="block text-xs font-semibold text-gray-700">รูปภาพ (อัปโหลดได้หลายรูป)</label>
                <input id="propImageFiles" type="file" accept="image/*" multiple
                    class="w-full text-sm text-gray-700">
                <div id="propImagePreview" class="grid grid-cols-4 gap-2 mt-2"></div>
            </div>

            {{-- Video (YouTube) URL --}}
            <div id="videoGroup" class="hidden space-y-2">
                <label class="block text-xs font-semibold text-gray-700">YouTube URL</label>
                <input id="propVideoUrl" type="text"
                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded text-sm"
                    placeholder="วางลิงก์ YouTube ที่นี่ เช่น https://youtu.be/VIDEOID">
                <div id="propVideoPreview" class="mt-2"></div>
                <p class="text-xs text-gray-400">ผู้สร้างวาง URL แล้วผู้ตอบจะสามารถดูวิดีโอได้</p>
            </div>

            {{-- Settings --}}
            <div class="space-y-3 pt-4 border-t border-gray-100">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" id="propRequired"
                        class="w-5 h-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="text-sm text-gray-700">ต้องการ (Required)</span>
                </label>
                {{-- Paneldynamic specific settings --}}
                <div id="panelSettingsGroup" class="hidden mt-4 space-y-3">
                    <label class="block text-xs font-semibold text-gray-700">Panel Settings</label>
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600 w-32">Instances</label>
                        <input id="propPanelCount" type="number" min="1" value="1"
                            class="w-24 px-2 py-1 border border-gray-200 rounded text-sm">
                    </div>
                    <div class="flex items-center gap-2">
                        <input id="propPanelAllowAdd" type="checkbox" class="w-5 h-5">
                        <label class="text-sm text-gray-600">Allow respondent to add panels</label>
                    </div>
                    <div class="flex items-center gap-2">
                        <input id="propPanelAllowRemove" type="checkbox" class="w-5 h-5">
                        <label class="text-sm text-gray-600">Allow respondent to remove panels</label>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Add button Text</label>
                        <input id="propPanelAddRowText" type="text"
                            class="w-full px-2 py-1 border border-gray-200 rounded text-sm"
                            placeholder="เพิ่มชุดคำถาม">
                    </div>
                </div>
            </div>

            {{-- Skip Logic Section --}}
            <div id="skipLogicGroup" class="hidden space-y-3 pt-4 border-t border-gray-100">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-semibold text-gray-700">
                        <i data-lucide="git-branch" class="w-4 h-4 inline mr-1"></i>
                        Skip Logic (ข้ามไปหน้าอื่น)
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="propSkipLogicEnabled" class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                        <span class="text-xs text-gray-500">เปิดใช้งาน</span>
                    </label>
                </div>
                
                <div id="skipLogicSettings" class="hidden space-y-3">
                    <p class="text-xs text-gray-500">กำหนดว่าเมื่อเลือกคำตอบใด เมื่อกด "ถัดไป" ให้ข้ามไปหน้าไหน</p>
                    
                    {{-- Rules Container --}}
                    <div id="skipLogicRules" class="space-y-3">
                        {{-- Rules will be rendered dynamically --}}
                    </div>
                    
                    <button id="addSkipRuleBtn" type="button"
                        class="w-full px-3 py-2 bg-blue-50 border border-blue-200 text-sm rounded-md text-blue-600 hover:bg-blue-100 flex items-center justify-center gap-2">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        เพิ่มเงื่อนไข
                    </button>
                </div>
            </div>

            {{-- Actions --}}
            <div class="pt-6 mt-4 border-t border-gray-100">
                <button id="deleteBtn"
                    class="w-full py-2 px-4 bg-white border border-red-200 text-red-600 hover:bg-red-50 rounded-md text-sm font-medium transition flex items-center justify-center gap-2 cursor-pointer">
                    <i data-lucide="trash-2" class="w-4 h-4"></i> ลบคำถามนี้
                </button>
            </div>
        </div>
    </div>

    <div id="noSelection"
        class="flex-1 flex flex-col items-center justify-center text-gray-400 p-8 text-center bg-gray-50/30">
        <i data-lucide="mouse-pointer-click" class="w-12 h-12 mb-3 opacity-20"></i>
        <p class="text-sm">เลือกคำถามเพื่อแก้ไขคุณสมบัติ</p>
    </div>
</aside>
