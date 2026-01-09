{{--
/**
 * ===========================================================================================
 * ไฟล์: ExCode-Create-survey.blade.php
 * ===========================================================================================
 * คืออะไร: ไฟล์สำรองโค้ดเก่า (Example/Backup Code)
 * 
 * ทำไมต้องมี: เก็บโค้ดเก่าไว้อ้างอิงก่อนที่จะแยกไฟล์เป็น partials
 *              ไม่ได้ใช้งานจริง เก็บไว้เป็น reference
 * 
 * หมายเหตุ: ไฟล์นี้ถูก comment out ทั้งหมด
 *              ใช้ Create-survey.blade.php แทน
 * 
 * ดูไฟล์ที่ใช้จริง:
 *    - Create-survey.blade.php: โครงสร้างหลัก + ใช้ partials
 *    - partials/toolbar.blade.php
 *    - partials/toolbox-sidebar.blade.php
 *    - partials/canvas.blade.php
 *    - partials/properties-sidebar.blade.php
 *    - partials/scripts/*.blade.php
 */
--}}

{{-- @extends('Layouts.HeadLayout')

@section('title', 'จัดการแบบสำรวจ')
<title>ระบบบริหารการจัดการแบบประเมิน</title>

@push('css')
    <link rel="stylesheet" href="{{ asset('css/create-survey.css') }}?v={{ time() }}">
@endpush
<script src="https://unpkg.com/lucide@latest"></script>





@section('content')
<div class="flex flex-col h-[calc(100vh-5rem)]">
    <!-- Toolbar / Sub-header -->
    <div class="bg-white border-b border-gray-200 h-12 flex items-center justify-between px-4 shrink-0 z-10">
        <div class="flex items-center h-full">
            <button onclick="location.href='{{ route('Form.list') }}'"
                class="h-full px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-2 cursor-pointer">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> กลับ
            </button>
            <button
                class="h-full px-6 text-blue-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-2 cursor-pointer">
                <i data-lucide="pen-tool" class="w-4 h-4"></i> ออกแบบ
            </button>
            <button id="previewBtn"
                class="h-full px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-2 cursor-pointer">
                <i data-lucide="eye" class="w-4 h-4"></i> ดูตัวอย่าง
            </button>
            <button id="viewJsonBtn"
                class="h-full px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-2 cursor-pointer">
                <i data-lucide="code" class="w-4 h-4"></i> ดู JSON
            </button>
        </div>
        <div>
            <button id="saveBtn"
                class="px-6 py-1.5 bg-white border border-blue-600 text-blue-600 hover:bg-blue-50 rounded font-medium transition flex items-center gap-2 cursor-pointer">
                <i data-lucide="save" class="w-4 h-4"></i> บันทึก
            </button>

        </div>
    </div>


    <div class="flex-1 flex overflow-hidden">
        <!-- Left Sidebar: Toolbox -->
        <aside
            class="w-72 bg-white border-r border-gray-200 flex flex-col shrink-0 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)] z-10 ">
            <div class="p-4 border-b border-gray-100">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                    <input id="toolSearch" type="text" placeholder="search"
                        class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>
            <div class="flex-1 overflow-y-auto">
                <div class="flex flex-col">
                    <!-- Tool Item -->
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="radio">
                        <i data-lucide="circle-dot" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Radio button</span>
                    </div>
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="rating">
                        <i data-lucide="star" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Rating Scale</span>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300 ml-auto"></i>
                    </div>
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="slider">
                        <i data-lucide="sliders-horizontal"
                            class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Slider</span>
                    </div>
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="checkbox">
                        <i data-lucide="check-square" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Checkboxes</span>
                    </div>
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="select">
                        <i data-lucide="chevron-down-square"
                            class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Dropdowns</span>
                    </div>
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="multiselect">
                        <i data-lucide="list-plus" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Multi-Select Dropdown</span>
                    </div>
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="boolean">
                        <i data-lucide="toggle-left" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Yes/No (Boolean)</span>
                    </div>
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="file">
                        <i data-lucide="upload-cloud" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">File Upload</span>
                    </div>
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="image">
                        <i data-lucide="image" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Image Picker</span>
                    </div>
                    <!-- Display-only image (for designers: place an image without it being a question) -->
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="image_display">
                        <i data-lucide="image" class="w-5 h-5 text-green-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Image (แปะรูปเฉยๆ)</span>
                    </div>
                    <!-- YouTube video (display-only) -->
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="video">
                        <i data-lucide="film" class="w-5 h-5 text-green-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">YouTube (วิดีโอ)</span>
                    </div>
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="ranking">
                        <i data-lucide="list-ordered" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Ranking</span>
                    </div>
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="paneldynamic">
                        <i data-lucide="layers" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Panel (ชุดคำถามย่อย)</span>
                    </div>
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="text">
                        <i data-lucide="type" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Single Input</span>
                    </div>
                    <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                        draggable="true" data-type="textarea">
                        <i data-lucide="align-left" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                        <span class="text-gray-700 font-medium">Long Text</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Center: Canvas -->
        <main class="flex-1 bg-[#DCE7F9] overflow-y-auto p-8 relative">
            <div class="max-w-4xl mx-auto flex flex-col gap-6 pb-20">

                <!-- Survey Title Block -->
                <div class="bg-white rounded-lg border border-blue-200 shadow-sm p-0 overflow-hidden">
                    <div class="h-2 bg-blue-600 w-full"></div>
                    <div class="p-6">
                        <input type="text" id="surveyTitle"
                            class="w-full text-2xl font-bold text-gray-800 border-b border-transparent hover:border-gray-300 focus:border-blue-500 focus:outline-none transition px-2 py-1 mb-2"
                            placeholder="ชื่อแบบสำรวจ">
                        <input type="text" id="surveyDesc"
                            class="w-full text-gray-500 border-b border-transparent hover:border-gray-300 focus:border-blue-500 focus:outline-none transition px-2 py-1"
                            placeholder="คำอธิบาย">
                    </div>
                </div>

                <!-- Page Block -->
                <div class="bg-white rounded-lg border border-blue-200 shadow-sm p-0 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                        <div class="flex items-center gap-4">
                            <h3 id="pageTitle" class="font-semibold text-gray-700">หน้าที่ 1</h3>
                            <div id="pagesBar" class="flex items-center gap-2"></div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-xs text-gray-400">คำอธิบาย</span>
                            <button id="addPageBtn" type="button"
                                class="px-3 py-1 bg-white border border-gray-300 rounded text-sm text-blue-600 hover:bg-blue-50 cursor-pointer">+
                                เพิ่มหน้า</button>
                        </div>
                    </div>
                    <div id="dropZone" class="p-6 min-h-[300px] flex flex-col gap-4">
                        <div id="emptyState"
                            class="flex flex-col items-center justify-center h-48 text-gray-400 border-2 border-dashed border-gray-200 rounded-lg bg-gray-50/50">
                            <i data-lucide="mouse-pointer-2" class="w-10 h-10 mb-2 opacity-50"></i>
                            <p>ลากคำถามมาวางที่นี่</p>
                        </div>
                    </div>
                    <!-- Add Question button -->
                    <div class="p-4 border-t border-gray-100 bg-gray-50 flex justify-center">
                        <button id="addQuestionBtn" type="button"
                            class="w-full py-3 bg-white border border-gray-300 rounded-lg shadow-sm text-blue-600 font-semibold hover:bg-blue-50 transition flex items-center justify-center gap-2 cursor-pointer">
                            เพิ่มข้อความ <i data-lucide="more-horizontal" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

            </div>

            <!-- Floating Actions removed -->
        </main>

        <!-- Right Sidebar: Properties -->
        <aside
            class="w-80 bg-white border-l border-gray-200 flex flex-col shrink-0 shadow-[-2px_0_5px_-2px_rgba(0,0,0,0.1)] z-10">
            <div class="flex border-b border-gray-200">
                <button
                    class="flex-1 py-3 text-sm font-semibold text-gray-800 border-b-2 border-blue-600 bg-blue-50/50 cursor-pointer">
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
                    <!-- Common Fields -->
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

                    <!-- Options (Dynamic) -->
                    <div id="optionsGroup" class="hidden space-y-2">
                        <label class="block text-xs font-semibold text-gray-700">ตัวเลือก</label>
                        <div id="optionsList" class="space-y-2"></div>
                        <div class="flex">
                            <button id="addOptionBtn" type="button"
                                class="px-3 py-2 bg-white border border-gray-300 text-sm rounded-md text-blue-600 hover:bg-blue-50">+
                                เพิ่มตัวเลือก</button>
                        </div>
                    </div>

                    <!-- Rating controls -->
                    <div id="ratingGroup" class="hidden space-y-2">
                        <label class="block text-xs font-semibold text-gray-700">Rating Scale</label>
                        <div class="flex items-center gap-3">
                            <button id="ratingDecrease" type="button"
                                class="px-3 py-1 bg-white border border-gray-300 rounded text-sm text-gray-700">-</button>
                            <div class="text-sm text-gray-700">Max: <span id="propRatingMax">5</span></div>
                            <button id="ratingIncrease" type="button"
                                class="px-3 py-1 bg-white border border-gray-300 rounded text-sm text-gray-700">+</button>
                        </div>
                        <p class="text-xs text-gray-400">ปรับจำนวนคะแนนสูงสุด (1-10)</p>
                    </div>

                    <!-- Slider controls -->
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

                    <!-- Image upload (for image picker) -->
                    <div id="imageUploadGroup" class="hidden space-y-2">
                        <label class="block text-xs font-semibold text-gray-700">รูปภาพ (อัปโหลดได้หลายรูป)</label>
                        <input id="propImageFiles" type="file" accept="image/*" multiple
                            class="w-full text-sm text-gray-700">
                        <div id="propImagePreview" class="grid grid-cols-4 gap-2 mt-2"></div>
                    </div>

                    <!-- Video (YouTube) URL -->
                    <div id="videoGroup" class="hidden space-y-2">
                        <label class="block text-xs font-semibold text-gray-700">YouTube URL</label>
                        <input id="propVideoUrl" type="text"
                            class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded text-sm"
                            placeholder="วางลิงก์ YouTube ที่นี่ เช่น https://youtu.be/VIDEOID">
                        <div id="propVideoPreview" class="mt-2"></div>
                        <p class="text-xs text-gray-400">ผู้สร้างวาง URL แล้วผู้ตอบจะสามารถดูวิดีโอได้</p>
                    </div>

                    <!-- Settings: keep only Required to simplify UI -->
                    <div class="space-y-3 pt-4 border-t border-gray-100">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" id="propRequired"
                                class="w-5 h-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                            <span class="text-sm text-gray-700">ต้องการ (Required)</span>
                        </label>
                        <!-- Paneldynamic specific settings -->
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

                    <!-- Actions -->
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
    </div>
</div>

    <!-- Manage Survey Modal -->
    <div id="manageSurveyModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md flex flex-col overflow-hidden">
            <div class="p-4 border-b border-gray-100 flex items-center justify-between bg-white">
                <h3 class="font-bold text-lg text-blue-900">จัดการแบบประเมิน</h3>
                <button id="closeManageModal" class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">วันที่เริ่ม</label>
                        <div class="relative">
                            <input type="datetime-local" id="surveyStartDate" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                        <p class="text-[10px] text-gray-400 mt-1">เว้นว่างไว้เพื่อใช้เวลาปัจจุบันเป็นวันที่เริ่ม (เริ่มทันที)</p>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">วันที่สิ้นสุด</label>
                        <div class="relative">
                            <input type="datetime-local" id="surveyEndDate" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                        </div>
                        <p class="text-[10px] text-gray-400 mt-1">เว้นว่างไว้หากต้องการให้แบบประเมินไม่มีกำหนด (เปิดเรื่อยๆ)</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">จำกัดจำนวน</label>
                        <input type="number" id="surveyLimit" value="100" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500 text-center">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">บทบาท</label>
                        <select id="surveyRole" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500 bg-white">
                            <option value="all">ทุกคน</option>
                            <option value="student">นักศึกษา</option>
                            <option value="staff">บุคลากร</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">สถานะ:</span>
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-500">แบบร่าง</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="surveyStatus" class="sr-only peer">
                                <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-500"></div>
                            </label>
                            <span class="text-sm text-green-600">ใช้งานอยู่</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">ซ่อน</span>
                         <div class="flex items-center gap-2">
                            <i data-lucide="lock" class="w-4 h-4 text-yellow-500"></i>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="surveyHidden" class="sr-only peer">
                                <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                            <i data-lucide="lock" class="w-4 h-4 text-yellow-500"></i>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <input type="text" id="surveyLink" value="https://BuuLib001..." readonly class="w-full border border-gray-300 rounded-full pl-4 pr-20 py-2 text-sm text-gray-600 bg-gray-50">
                    <button id="copyLinkBtn" class="absolute right-1 top-1 bottom-1 bg-blue-900 text-white px-4 rounded-full text-xs hover:bg-blue-800 transition">คัดลอก</button>
                </div>

                <button id="confirmSaveBtn" class="w-full bg-white border border-gray-300 text-gray-700 py-2 rounded hover:bg-gray-50 transition font-medium">บันทึก</button>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div id="previewModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">
            <div class="p-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                    <i data-lucide="eye" class="w-4 h-4 text-blue-600"></i> ตัวอย่างแบบฟอร์ม
                </h3>
                <button id="closePreview"
                    class="p-1 hover:bg-gray-200 rounded-full transition text-gray-500 cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="p-0 overflow-y-auto bg-gray-100 flex-1">
                <div class="max-w-3xl mx-auto my-8 bg-white shadow-sm border border-gray-200 rounded-lg overflow-hidden">
                    <div class="h-2 bg-blue-600 w-full"></div>
                    <div class="p-8">
                        <h1 id="previewTitle" class="text-2xl font-bold text-gray-900 mb-2"></h1>
                        <p id="previewDesc" class="text-gray-500 mb-8 pb-6 border-b border-gray-100"></p>
                        <form id="previewForm" class="space-y-8"></form>
                    </div>
                    <div class="bg-gray-50 px-8 py-4 border-t border-gray-100 flex justify-between items-center">
                        <span class="text-xs text-gray-400">Powered by BUU Library</span>
                        <div class="flex items-center gap-2">
                            <button id="previewPrevBtn" type="button"
                                class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 text-sm hidden">ก่อนหน้า</button>
                            <button id="previewNextBtn" type="button"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium text-sm hidden">ถัดไป</button>
                            <button id="previewSubmitBtn" type="button"
                                class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium text-sm">ส่งแบบสอบถาม</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JSON Modal -->
    <div id="jsonModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden">
            <div class="p-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                    <i data-lucide="code" class="w-4 h-4 text-blue-600"></i> JSON ของแบบฟอร์ม
                </h3>
                <div class="flex items-center gap-2">
                    <button id="copyJsonBtn"
                        class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">คัดลอก</button>
                    <button id="closeJson"
                        class="p-1 hover:bg-gray-200 rounded-full transition text-gray-500 cursor-pointer">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
            <div class="p-4 overflow-y-auto bg-gray-50 flex-1">
                <textarea id="jsonContent"
                    class="w-full h-full min-h-[300px] p-4 text-sm font-mono bg-white border border-gray-200 rounded" readonly></textarea>
            </div>
            <div class="bg-gray-50 px-4 py-3 border-t border-gray-100 flex justify-end">
                <button id="closeJsonFooter"
                    class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50">ปิด</button>
            </div>
        </div>
    </div>


    <script>
        lucide.createIcons();

        // State with pages (keep backwards-compatible state.elements pointing to current page)
        const state = {
            pages: []
        };
        let currentPageIndex = 0;
        let selectedId = null;

        // Initialize first page
        function createPage(title = 'หน้าที่ใหม่') {
            return {
                id: 'p_' + Math.random().toString(36).substr(2, 9),
                title,
                elements: []
            };
        }
        const firstPage = createPage('หน้าที่ 1');
        state.pages.push(firstPage);
        // Keep state.elements as a reference to current page's elements for existing code
        state.elements = state.pages[0].elements;

        // ... (previous code)

        // DOM Elements
        const dropZone = document.getElementById('dropZone');
        const emptyState = document.getElementById('emptyState');
        const propertiesPanel = document.getElementById('propertiesPanel');
        const noSelection = document.getElementById('noSelection');
        const addQuestionBtn = document.getElementById('addQuestionBtn'); // New
        const addPageBtn = document.getElementById('addPageBtn');
        const nextBtn = document.getElementById('nextBtn'); // New
        const zoomInBtn = document.getElementById('zoomInBtn'); // New
        const zoomOutBtn = document.getElementById('zoomOutBtn'); // New
        const fitScreenBtn = document.getElementById('fitScreenBtn'); // New

        // ... (previous code)

        // Add Question button
        if (addQuestionBtn) {
            addQuestionBtn.addEventListener('click', () => {
                // Create a non-interactive heading/text-block for the survey author
                // This is not a question and does not expect an answer; it's used
                // to group or label sections inside the survey.
                addElement('heading');
                // Scroll to bottom so the newly added item is visible
                setTimeout(() => {
                    dropZone.lastElementChild.scrollIntoView({
                        behavior: 'smooth'
                    });
                }, 100);
            });
        }

        // Add Page button
        if (addPageBtn) {
            addPageBtn.addEventListener('click', () => {
                const newPage = createPage('หน้าที่ ' + (state.pages.length + 1));
                state.pages.push(newPage);
                // switch to new page
                currentPageIndex = state.pages.length - 1;
                state.elements = state.pages[currentPageIndex].elements;
                renderPagesBar();
                render();
                // clear selection
                selectedId = null;
                propertiesPanel.classList.add('hidden');
                noSelection.classList.remove('hidden');
            });
        }

        // Next button
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                alert('ไปที่ขั้นตอนถัดไป (ยังไม่เปิดใช้งาน)');
            });
        }

        // Zoom Logic
        let currentZoom = 1;

        function updateZoom() {
            dropZone.style.transform = `scale(${currentZoom})`;
            dropZone.style.transformOrigin = 'top center';
        }

        if (zoomInBtn) {
            zoomInBtn.addEventListener('click', () => {
                if (currentZoom < 1.5) {
                    currentZoom += 0.1;
                    updateZoom();
                }
            });
        }

        if (zoomOutBtn) {
            zoomOutBtn.addEventListener('click', () => {
                if (currentZoom > 0.5) {
                    currentZoom -= 0.1;
                    updateZoom();
                }
            });
        }

        if (fitScreenBtn) {
            fitScreenBtn.addEventListener('click', () => {
                currentZoom = 1;
                updateZoom();
            });
        }

        // ... (previous code)

        function duplicateElement(id, e) {
            if (e) e.stopPropagation();
            const el = state.elements.find(e => e.id === id);
            if (!el) return;

            const newEl = JSON.parse(JSON.stringify(el));
            newEl.id = uid();
            newEl.label += ' (Copy)';

            const idx = state.elements.findIndex(e => e.id === id);
            state.elements.splice(idx + 1, 0, newEl);

            render();
            selectElement(newEl.id);
        }

        // Pages UI
        const pagesBar = document.getElementById('pagesBar');

        function renderPagesBar() {
            if (!pagesBar) return;
            pagesBar.innerHTML = '';
            state.pages.forEach((p, idx) => {
                // container for page button + delete
                const wrap = document.createElement('div');
                wrap.className = 'flex items-center gap-2';

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className =
                    `px-2 py-1 rounded text-sm ${idx === currentPageIndex ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border border-gray-200'}`;
                btn.textContent = p.title;
                btn.addEventListener('click', () => {
                    currentPageIndex = idx;
                    state.elements = state.pages[currentPageIndex].elements;
                    renderPagesBar();
                    render();
                    // clear selection
                    selectedId = null;
                    propertiesPanel.classList.add('hidden');
                    noSelection.classList.remove('hidden');
                });

                const del = document.createElement('button');
                del.type = 'button';
                del.title = 'ลบหน้านี้';
                del.className = 'text-red-500 hover:text-red-700 px-2 py-1';
                del.innerHTML =
                    '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
                del.addEventListener('click', (ev) => {
                    ev.stopPropagation();
                    // Ask for confirmation before deleting
                    const confirmed = window.confirm(
                        'คุณแน่ใจหรือไม่ว่าต้องการลบหน้านี้? การลบจะทำให้เนื้อหาทั้งหมดของหน้านี้หายไป.'
                    );
                    if (!confirmed) return;
                    // If only one page, clear its elements instead of removing the page
                    if (state.pages.length <= 1) {
                        state.pages[0].elements = [];
                        state.elements = state.pages[0].elements;
                        // keep a single page titled 'หน้าที่ 1'
                        state.pages[0].title = 'หน้าที่ 1';
                    } else {
                        // remove the page
                        state.pages.splice(idx, 1);
                        // renumber titles
                        state.pages.forEach((pp, i) => pp.title = 'หน้าที่ ' + (i + 1));
                        // adjust currentPageIndex
                        if (currentPageIndex > idx) currentPageIndex -= 1;
                        else if (currentPageIndex === idx) currentPageIndex = Math.max(0, Math.min(idx,
                            state.pages.length - 1));
                        state.elements = state.pages[currentPageIndex].elements;
                    }
                    renderPagesBar();
                    render();
                    // clear selection
                    selectedId = null;
                    propertiesPanel.classList.add('hidden');
                    noSelection.classList.remove('hidden');
                });

                wrap.appendChild(btn);
                wrap.appendChild(del);
                pagesBar.appendChild(wrap);
            });
            // update page title
            const pageTitle = document.getElementById('pageTitle');
            if (pageTitle) pageTitle.textContent = state.pages[currentPageIndex].title;
        }
        // initial pages bar render
        setTimeout(renderPagesBar, 0);

        // ... (previous code)

        const propId = document.getElementById('propId');
        const propLabel = document.getElementById('propLabel');
        const propPlaceholder = document.getElementById('propPlaceholder');
        const propRequired = document.getElementById('propRequired');
        const optionsList = document.getElementById('optionsList');
        const addOptionBtn = document.getElementById('addOptionBtn');
        const imageUploadGroup = document.getElementById('imageUploadGroup');
        const propImageFiles = document.getElementById('propImageFiles');
        const propImagePreview = document.getElementById('propImagePreview');
        const videoGroup = document.getElementById('videoGroup');
        const propVideoUrl = document.getElementById('propVideoUrl');
        const propVideoPreview = document.getElementById('propVideoPreview');
        const optionsGroup = document.getElementById('optionsGroup');
        const deleteBtn = document.getElementById('deleteBtn');
        const ratingGroup = document.getElementById('ratingGroup');
        const propRatingMax = document.getElementById('propRatingMax');
        const ratingDecrease = document.getElementById('ratingDecrease');
        const ratingIncrease = document.getElementById('ratingIncrease');

        // Panel properties
        const panelSettingsGroup = document.getElementById('panelSettingsGroup');
        const propPanelCount = document.getElementById('propPanelCount');
        const propPanelAllowAdd = document.getElementById('propPanelAllowAdd');
        const propPanelAllowRemove = document.getElementById('propPanelAllowRemove');
        const propPanelAddRowText = document.getElementById('propPanelAddRowText');

        // Slider controls
        const sliderGroup = document.getElementById('sliderGroup');
        const propSliderMin = document.getElementById('propSliderMin');
        const propSliderMax = document.getElementById('propSliderMax');
        const propSliderStep = document.getElementById('propSliderStep');
        const sliderMinDecrease = document.getElementById('sliderMinDecrease');
        const sliderMinIncrease = document.getElementById('sliderMinIncrease');
        const sliderMaxDecrease = document.getElementById('sliderMaxDecrease');
        const sliderMaxIncrease = document.getElementById('sliderMaxIncrease');
        const sliderStepDecrease = document.getElementById('sliderStepDecrease');
        const sliderStepIncrease = document.getElementById('sliderStepIncrease');

        // Drag & Drop
        document.querySelectorAll('.draggable-item').forEach(item => {
            item.addEventListener('dragstart', (e) => {
                e.dataTransfer.setData('type', item.dataset.type);
                e.dataTransfer.effectAllowed = 'copy';
            });
        });

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('bg-blue-50/50');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('bg-blue-50/50');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('bg-blue-50/50');
            // Support moving existing cards (reorder)
            const movedId = e.dataTransfer.getData('move-card');
            if (movedId) {
                const from = state.elements.findIndex(x => x.id === movedId);
                if (from === -1) return;
                const item = state.elements.splice(from, 1)[0];
                // Append to end when dropped on empty area
                state.elements.push(item);
                render();
                selectElement(movedId);
                return;
            }

            const type = e.dataTransfer.getData('type');
            if (type) {
                // If user has a panel selected, treat drops onto the page as adding into that panel
                const panelOnPage = e.target && e.target.closest ? e.target.closest('[data-panel-drop]') : null;
                if (panelOnPage) {
                    const pid = panelOnPage.getAttribute('data-panel-drop');
                    if (pid) {
                        addChildElement(pid, type);
                        return;
                    }
                }
                // fallback: if a panel is selected in properties, add into that panel
                const selectedPanel = state.elements.find(x => x.id === selectedId && x.type === 'paneldynamic');
                if (selectedPanel) {
                    addChildElement(selectedPanel.id, type);
                    return;
                }
                // otherwise add as top-level element
                addElement(type);
            }
        });

        function uid() {
            return 'q_' + Math.random().toString(36).substr(2, 9);
        }

        // Convert various YouTube URL formats to an embeddable URL
        function toYouTubeEmbed(url) {
            if (!url) return null;
            try {
                // Attempt to extract the 11-char video id
                const m = url.match(/(?:v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]{11})/);
                if (m && m[1]) return 'https://www.youtube.com/embed/' + m[1];
                // fallback: if the url looks like a full youtube path, try splitting
                const q = new URL(url, window.location.href);
                if (q.searchParams && q.searchParams.get('v')) return 'https://www.youtube.com/embed/' + q.searchParams.get(
                    'v');
            } catch (err) {
                // ignore
            }
            return null;
        }

        // Recursively re-id template elements to ensure unique ids when cloning
        function reIdTemplateElements(arr) {
            if (!arr || !Array.isArray(arr)) return arr;
            return arr.map(function(item) {
                const copy = JSON.parse(JSON.stringify(item));
                copy.id = uid();
                if (copy.templateElements && Array.isArray(copy.templateElements)) {
                    copy.templateElements = reIdTemplateElements(copy.templateElements);
                }
                return copy;
            });
        }

        // Find an element by id recursively through state.elements and nested templateElements
        function findElementRecursive(id, list) {
            list = list || state.elements;
            for (var i = 0; i < list.length; i++) {
                var el = list[i];
                if (el.id === id) return el;
                if (el.templateElements && Array.isArray(el.templateElements)) {
                    var found = findElementRecursive(id, el.templateElements);
                    if (found) return found;
                }
            }
            return null;
        }

        // Find an element by id and also return its parent and the list it belongs to
        function findElementRecursiveWithParent(id, list, parent) {
            list = list || state.elements;
            for (var i = 0; i < list.length; i++) {
                var el = list[i];
                if (el.id === id) return {
                    el: el,
                    parent: parent || null,
                    list: list
                };
                if (el.templateElements && Array.isArray(el.templateElements)) {
                    var found = findElementRecursiveWithParent(id, el.templateElements, el);
                    if (found) return found;
                }
                if (el.children && Array.isArray(el.children)) {
                    var found = findElementRecursiveWithParent(id, el.children, el);
                    if (found) return found;
                }
            }
            return null;
        }

        // Render a preview HTML for a single child element (used inside panels)
        function renderChildPreview(c, displayNum, parentId) {
            if (!c) return '';
            var s = '';
            var childBadge = c.displayOnly ? '' :
                `<span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500">${displayNum}</span>`;
            s +=
                `<div class="canvas-element p-6 bg-white rounded-lg border cursor-pointer relative group hover:shadow-md ${selectedId === c.id ? 'selected border-blue-600 ring-1 ring-blue-200' : 'border-gray-200'}" data-child-id="${c.id}" onclick="(function(ev){ ev.stopPropagation(); selectElement('${c.id}'); }).call(this,event)">`;
            s +=
                `<div class="flex justify-between items-start mb-3"><div class="flex items-center gap-3">${childBadge}<div class="text-sm text-gray-700 truncate">${c.label || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'}</div></div><div class="opacity-0 group-hover:opacity-100 transition flex gap-2 items-center">`;
            // Move Up
            if (parentId) s +=
                `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="(function(ev){ ev.stopPropagation(); moveChild('${parentId}','${c.id}','up', ev); }).call(this,event)">&#9650;</button>`;
            else s += `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up">&#9650;</button>`;
            // Move Down
            if (parentId) s +=
                `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="(function(ev){ ev.stopPropagation(); moveChild('${parentId}','${c.id}','down', ev); }).call(this,event)">&#9660;</button>`;
            else s += `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down">&#9660;</button>`;
            // Duplicate
            if (parentId) s +=
                `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate" onclick="(function(ev){ ev.stopPropagation(); duplicateChildElement('${parentId}','${c.id}', ev); }).call(this,event)"><i data-lucide="copy" class="w-4 h-4"></i></button>`;
            else s +=
                `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate"><i data-lucide="copy" class="w-4 h-4"></i></button>`;
            // Delete
            if (parentId) s +=
                `<button class="p-1 hover:bg-red-50 rounded text-red-500" title="Delete" onclick="(function(ev){ ev.stopPropagation(); deleteChildElement('${parentId}','${c.id}', ev); }).call(this,event)"><i data-lucide="trash-2" class="w-4 h-4"></i></button>`;
            else s +=
                `<button class="p-1 hover:bg-red-50 rounded text-red-500" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>`;
            s += `</div></div>`;
            s += `<div class="pl-4 pointer-events-none opacity-80">`;
            if (c.type === 'text') s +=
                `<input type="text" class="w-full border-b border-gray-300 py-2 bg-transparent text-gray-600 placeholder-gray-300" placeholder="${c.placeholder||'คำตอบของคุณ...'}" disabled>`;
            else if (c.type === 'textarea') s +=
                `<textarea class="w-full border border-gray-300 rounded-md p-3 bg-gray-50 text-gray-600 placeholder-gray-300" rows="3" placeholder="${c.placeholder||'คำตอบของคุณ...'}" disabled></textarea>`;
            else if (c.type === 'select') s +=
                `<div class="relative"><select class="w-full border border-gray-300 rounded-md py-2 px-3 bg-white appearance-none" disabled><option>กรุณาเลือก...</option></select><i data-lucide="chevron-down" class="absolute right-3 top-3 w-4 h-4 text-gray-400"></i></div>`;
            else if (c.type === 'multiselect') s +=
                `<div class="relative"><select class="w-full border border-gray-300 rounded-md py-2 px-3 bg-white appearance-none" multiple disabled><option>ตัวเลือก 1</option><option>ตัวเลือก 2</option></select></div>`;
            else if (c.type === 'radio') {
                s += `<div class="space-y-3">`;
                (c.options || []).forEach(function(opt) {
                    s +=
                        `<div class="flex items-center gap-3"><div class="w-5 h-5 rounded-full border border-gray-300 flex items-center justify-center"></div><span class="text-gray-600">${opt}</span></div>`;
                });
                s += `</div>`;
            } else if (c.type === 'checkbox') {
                s += `<div class="space-y-3">`;
                (c.options || []).forEach(function(opt) {
                    s +=
                        `<div class="flex items-center gap-3"><div class="w-5 h-5 rounded border border-gray-300 flex items-center justify-center"></div><span class="text-gray-600">${opt}</span></div>`;
                });
                s += `</div>`;
            } else if (c.type === 'rating') {
                s += `<div class="flex items-center justify-center gap-3">`;
                for (var i = 1; i <= (c.max || 5); i++) {
                    s +=
                        `<div class="px-1"><div class="w-12 h-12 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 font-medium">${i}</div></div>`;
                }
                s += `</div>`;
            } else if (c.type === 'slider') s +=
                `<div class="w-full pt-4 pb-2"><div class="h-2 bg-gray-200 rounded-full relative"><div class="absolute left-1/2 w-4 h-4 bg-blue-600 rounded-full -top-1 border-2 border-white shadow"></div></div><div class="flex justify-between text-xs text-gray-400 mt-2"><span>${c.min||0}</span><span>${c.max||100}</span></div></div>`;
            else if (c.type === 'boolean') s +=
                `<div class="flex items-center gap-6"><label class="flex items-center gap-2"><div class="w-5 h-5 rounded-full border border-gray-300"></div> <span>${c.trueLabel||'ใช่'}</span></label><label class="flex items-center gap-2"><div class="w-5 h-5 rounded-full border border-gray-300"></div> <span>${c.falseLabel||'ไม่ใช่'}</span></label></div>`;
            else if (c.type === 'file') s +=
                `<div class="border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-400 bg-gray-50"><i data-lucide="upload-cloud" class="w-8 h-8 mb-2"></i><span>ลากไฟล์มาวาง หรือ คลิกเพื่ออัปโหลด</span></div>`;
            else if (c.type === 'image') {
                if (c.options && c.options.length) {
                    var si = `<div class="grid grid-cols-3 gap-4">`;
                    c.options.forEach(function(src) {
                        si +=
                            `<div class="aspect-video bg-gray-100 rounded border border-gray-200 overflow-hidden"><img src="${src}" class="w-full h-full object-cover"/></div>`;
                    });
                    si += `</div>`;
                    s += si;
                } else s +=
                    `<div class="grid grid-cols-3 gap-4"><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
            } else if (c.type === 'video') {
                const emb = toYouTubeEmbed(c.videoUrl || '');
                if (emb) s +=
                    `<div class="aspect-video rounded overflow-hidden border"><iframe src="${emb}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>`;
                else s +=
                    `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube เพื่อดูตัวอย่าง</div>`;
            } else if (c.type === 'image') {
                if (c.options && c.options.length) {
                    var si = `<div class="grid grid-cols-3 gap-4">`;
                    c.options.forEach(function(src) {
                        si +=
                            `<div class="aspect-video bg-gray-100 rounded border border-gray-200 overflow-hidden"><img src="${src}" class="w-full h-full object-cover"/></div>`;
                    });
                    si += `</div>`;
                    s += si;
                } else s +=
                    `<div class="grid grid-cols-3 gap-4"><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
            } else if (c.type === 'ranking') {
                s += `<div class="space-y-2">`;
                (c.options || ['Item A', 'Item B', 'Item C']).forEach(function(opt) {
                    s +=
                        `<div class="flex items-center gap-3 p-3 bg-gray-50 border border-gray-200 rounded"><i data-lucide="grip-vertical" class="w-4 h-4 text-gray-400"></i><span class="text-gray-600">${opt}</span></div>`;
                });
                s += `</div>`;
            }
            s += `</div></div>`;
            return s;
        }

        // Render a full panel card (used for top-level and nested panels)
        function renderPanelHTML(panel, prefix) {
            var html = '';
            html +=
                `<div class="canvas-element p-6 bg-white rounded-lg border cursor-pointer relative group hover:shadow-md ${selectedId === panel.id ? 'selected border-blue-600 ring-1 ring-blue-200' : 'border-gray-200'}" data-panel-id="${panel.id}" onclick="(function(ev){ ev.stopPropagation(); selectElement('${panel.id}'); }).call(this,event)">`;
            html +=
                `<div class="flex justify-between items-start mb-4"><div class="flex items-center gap-3"><span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500">${prefix}</span><h4 class="font-medium text-gray-800 text-lg whitespace-nowrap overflow-hidden truncate">${panel.label} ${panel.required ? '<span class="text-red-500">*</span>' : ''}</h4></div><div class="opacity-0 group-hover:opacity-100 transition flex gap-2 items-center">`;
            // If a parentId is provided (nested panel) use child operations, otherwise fallback to top-level handlers
            var parentArg = typeof arguments[2] !== 'undefined' ? arguments[2] : null;
            if (parentArg) {
                html +=
                    `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="(function(ev){ ev.stopPropagation(); moveChild('${parentArg}','${panel.id}','up', ev); }).call(this,event)">&#9650;</button>`;
                html +=
                    `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="(function(ev){ ev.stopPropagation(); moveChild('${parentArg}','${panel.id}','down', ev); }).call(this,event)">&#9660;</button>`;
                html +=
                    `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate" onclick="(function(ev){ ev.stopPropagation(); duplicateChildElement('${parentArg}','${panel.id}', ev); }).call(this,event)"><i data-lucide="copy" class="w-4 h-4"></i></button>`;
                html +=
                    `<button class="p-1 hover:bg-red-50 rounded text-red-500" title="Delete" onclick="(function(ev){ ev.stopPropagation(); deleteChildElement('${parentArg}','${panel.id}', ev); }).call(this,event)"><i data-lucide="trash-2" class="w-4 h-4"></i></button>`;
            } else {
                html +=
                    `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="moveCard('${panel.id}','up', event)">&#9650;</button>`;
                html +=
                    `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="moveCard('${panel.id}','down', event)">&#9660;</button>`;
                html +=
                    `<button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate" onclick="duplicateElement('${panel.id}', event)"><i data-lucide="copy" class="w-4 h-4"></i></button>`;
                html +=
                    `<button class="p-1 hover:bg-red-50 rounded text-red-500" title="Delete" onclick="deleteElement('${panel.id}', event)"><i data-lucide="trash-2" class="w-4 h-4"></i></button>`;
            }
            html += `</div></div>`;
            html += `<div class="pl-0 pointer-events-auto space-y-3">`;
            const instances = panel.panelCount || 1;
            for (var pi = 0; pi < instances; pi++) {
                html += `<div class="mt-2 p-0 bg-gray-50 rounded border border-gray-100">`;
                html +=
                    `<div class="flex items-center justify-between text-sm text-gray-600 mb-2"><div>ชุดที่ ${pi + 1}</div></div>`;
                html += `<div class="space-y-2">`;
                html += (panel.templateElements || []).map(function(c, ci) {
                    var childIndex = (panel.templateElements || []).slice(0, ci + 1).filter(function(x) {
                        return !x.isHeading;
                    }).length;
                    var pref = prefix + '.' + childIndex;
                    if (c.type === 'paneldynamic') return renderPanelHTML(c, pref, panel.id);
                    return renderChildPreview(c, pref, panel.id);
                }).join('');
                html += `</div>`;
                html += `</div>`;
            }
            // dashed drop area
            html +=
                `<div class="mt-3 p-3 border-dashed border-2 border-gray-100 rounded text-center text-sm text-gray-500" data-panel-drop="${panel.id}" ondragover="event.preventDefault(); this.classList.add('ring-2','ring-blue-300');" ondragleave="this.classList.remove('ring-2','ring-blue-300');" ondrop="(function(ev){ ev.preventDefault(); ev.stopPropagation(); this.classList.remove('ring-2','ring-blue-300'); const moved = ev.dataTransfer.getData('move-card'); if (moved) { moveCardToPanel(moved, '${panel.id}'); return } const type = ev.dataTransfer.getData('type'); if (type) addChildElement('${panel.id}', type); }).call(this,event)">ลากเครื่องมือจากกล่องเครื่องมือมาวางที่นี่ เพื่อเพิ่มเป็นคำถามย่อยในชุด</div>`;
            html += `</div>`;
            // close outer panel wrapper
            html += `</div>`;
            return html;
        }

        function addElement(type) {
            const el = {
                id: uid(),
                type,
                label: '',
                required: false,
                placeholder: '',
                options: []
            };

            // Defaults per type (labels intentionally empty so user must fill them)
            if (type === 'text') el.label = '';
            // heading: a non-answer text block for section headings
            if (type === 'heading') {
                el.label = '';
                // mark explicit flag so other code can treat it specially if needed
                el.isHeading = true;
            }
            if (type === 'textarea') el.label = '';
            if (type === 'rating') {
                el.label = '';
                el.max = 5;
            }
            if (type === 'slider') {
                el.label = '';
                el.min = 0;
                el.max = 100;
                el.step = 1;
            }
            if (type === 'boolean') {
                el.label = '';
                el.trueLabel = 'ใช่';
                el.falseLabel = 'ไม่ใช่';
            }
            if (type === 'file') el.label = '';
            if (type === 'image') el.label = '';
            // YouTube/video display-only element
            if (type === 'video') {
                el.label = '';
                el.displayOnly = true; // not a question
                el.videoUrl = '';
            }
            // Display-only image used for designers to paste images (not a question)
            if (type === 'image_display') {
                el.type = 'image';
                el.label = '';
                el.displayOnly = true;
                el.options = [];
            }
            if (type === 'ranking') el.label = '';

            // paneldynamic: container for template elements (SurveyJS-like)
            if (type === 'paneldynamic') {
                el.label = 'ชุดคำถามย่อย (Panel)';
                el.templateElements = []; // design-time template for each panel instance
                el.panelCount = 1; // number of instances to show in preview/respondent
                el.addRowText = 'เพิ่มชุดคำถาม';
                el.isPanel = true;
            }

            // Default options for choice-like controls
            if (['radio', 'checkbox', 'select', 'multiselect', 'ranking'].includes(type)) {
                el.options = ['ตัวเลือกที่ 1', 'ตัวเลือกที่ 2', 'ตัวเลือกที่ 3'];
            }

            state.elements.push(el);
            render();
            selectElement(el.id);
        }

        function render() {
            dropZone.innerHTML = '';
            if (state.elements.length === 0) {
                dropZone.appendChild(emptyState);
                return;
            }

            state.elements.forEach((el, index) => {
                // Compute displayed question number that skips heading elements and display-only images
                const displayIndex = state.elements.slice(0, index + 1).filter(x => !x.isHeading && !x.displayOnly)
                    .length;
                // Header badge HTML (empty for display-only elements)
                const headerBadge = el.displayOnly ? '' :
                    `<span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500">${displayIndex}</span>`;
                const div = document.createElement('div');
                div.dataset.id = el.id;
                div.className =
                    `canvas-element p-6 bg-white rounded-lg border cursor-pointer relative group hover:shadow-md ${selectedId === el.id ? 'selected border-blue-600 ring-1 ring-blue-200' : 'border-gray-200'}`;
                div.onclick = (e) => {
                    e.stopPropagation();
                    selectElement(el.id);
                };

                // Make card droppable and use a dedicated drag handle in the header to start dragging
                div.addEventListener('dragover', (ev) => {
                    ev.preventDefault();
                    div.classList.add('drop-over');
                });
                div.addEventListener('dragleave', () => {
                    div.classList.remove('drop-over');
                });
                div.addEventListener('drop', (ev) => {
                    ev.preventDefault();
                    div.classList.remove('drop-over');
                    const movedId = ev.dataTransfer.getData('move-card');
                    if (!movedId) return;
                    const from = state.elements.findIndex(x => x.id === movedId);
                    const to = state.elements.findIndex(x => x.id === el.id);
                    if (from === -1 || to === -1 || from === to) return;
                    const item = state.elements.splice(from, 1)[0];
                    // Adjust target index when removing an earlier item
                    let insertAt = to;
                    if (from < to) insertAt = to - 1;
                    if (insertAt < 0) insertAt = 0;
                    state.elements.splice(insertAt, 0, item);
                    render();
                    selectElement(movedId);
                });

                // Header + body of the question card
                let content = '';

                // Render headings as a single-line editable title resembling the survey title
                if (el.type === 'heading') {
                    content += `
            <div class="flex justify-between items-start mb-4">
              <div class="flex items-center gap-3">
                <h2 class="text-2xl font-bold text-gray-900 whitespace-nowrap overflow-hidden truncate heading-edit" contenteditable="true" data-id="${el.id}">${el.label || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'}</h2>
              </div>
              <div class="opacity-0 group-hover:opacity-100 transition flex gap-2 items-center">
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="moveCard('${el.id}','up', event)">&#9650;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="moveCard('${el.id}','down', event)">&#9660;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate"><i data-lucide="copy" class="w-4 h-4"></i></button>
                <button class="p-1 hover:bg-red-50 rounded text-red-500" onclick="deleteElement('${el.id}', event)" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
            </div>
          `;

                    // Minimal body container (no inputs) but allow pointer events so the heading is editable
                    content += `<div class="pl-0 pointer-events-auto opacity-100"></div>`;
                } else if (el.type === 'paneldynamic') {
                    // Paneldynamic (container) preview: show header and compact list of template elements
                    content += `
            <div class="flex justify-between items-start mb-4">
              <div class="flex items-center gap-3">
                ${headerBadge}
                <h4 class="font-medium text-gray-800 text-lg whitespace-nowrap overflow-hidden truncate">${el.label || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'} ${el.required ? '<span class="text-red-500">*</span>' : ''}</h4>
              </div>
              <div class="opacity-0 group-hover:opacity-100 transition flex gap-2 items-center">
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="moveCard('${el.id}','up', event)">&#9650;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="moveCard('${el.id}','down', event)">&#9660;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate"><i data-lucide="copy" class="w-4 h-4"></i></button>
                <button class="p-1 hover:bg-red-50 rounded text-red-500" onclick="deleteElement('${el.id}', event)" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
            </div>
          `;

                    // Render instances according to panelCount so builder preview matches respondent
                    content += `<div class="pl-6 pointer-events-auto space-y-3">`;
                    const instances = el.panelCount || 1;
                    for (let pi = 0; pi < instances; pi++) {
                        content += `<div class="mt-2 p-3 bg-gray-50 rounded border border-gray-100">`;
                        content +=
                            `<div class="flex items-center justify-between text-sm text-gray-600 mb-2"><div>ชุดที่ ${pi + 1}</div></div>`;
                        content += `<div class="space-y-2">`;
                        content += (el.templateElements || []).map((c, ci) => {
                            const childIndex = (el.templateElements || []).slice(0, ci + 1).filter(x => !x
                                .isHeading).length;
                            const disp = `${displayIndex}.${childIndex}`;
                            if (c.type === 'paneldynamic') return renderPanelHTML(c, disp, el.id);
                            return renderChildPreview(c, disp, el.id);
                        }).join('');
                        content += `</div>`;
                        content += `</div>`;
                    }
                    // Note: no "add child" button — use drag & drop from the toolbox into the dashed area below
                    content +=
                        `<div class="mt-3 p-3 border-dashed border-2 border-gray-100 rounded text-center text-sm text-gray-500" data-panel-drop="${el.id}" ondragover="event.preventDefault(); this.classList.add('ring-2','ring-blue-300');" ondragleave="this.classList.remove('ring-2','ring-blue-300');" ondrop="(function(ev){ ev.preventDefault(); ev.stopPropagation(); this.classList.remove('ring-2','ring-blue-300'); const moved = ev.dataTransfer.getData('move-card'); if (moved) { moveCardToPanel(moved, '${el.id}'); return } const type = ev.dataTransfer.getData('type'); if (type) addChildElement('${el.id}', type); }).call(this,event)">ลากเครื่องมือจากกล่องเครื่องมือมาวางที่นี่ เพื่อเพิ่มเป็นคำถามย่อยในชุด</div>`;
                    content += `</div>`;

                    div.innerHTML = content;
                    dropZone.appendChild(div);
                    lucide.createIcons();
                    // wire up child click selection inside panel (delegation)
                    div.querySelectorAll('[data-panel-drop]').forEach(n => n.addEventListener('click', (ev) => ev
                        .stopPropagation()));
                    // done with panel rendering
                    return;
                } else {
                    // Default (question) rendering
                    content += `
            <div class="flex justify-between items-start mb-4">
                <div class="flex items-center gap-3">
                  ${headerBadge}
                  <h4 class="font-medium text-gray-800 text-lg whitespace-nowrap overflow-hidden truncate">${el.label || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'} ${el.required ? '<span class="text-red-500">*</span>' : ''}</h4>
                </div>
              <div class="opacity-0 group-hover:opacity-100 transition flex gap-2 items-center">
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="moveCard('${el.id}','up', event)">&#9650;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="moveCard('${el.id}','down', event)">&#9660;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate"><i data-lucide="copy" class="w-4 h-4"></i></button>
                <button class="p-1 hover:bg-red-50 rounded text-red-500" onclick="deleteElement('${el.id}', event)" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
            </div>
          `;

                    content += `<div class="pl-9 pointer-events-none opacity-80">`;
                }

                if (el.type === 'text') {
                    content +=
                        `<input type="text" class="w-full border-b border-gray-300 py-2 bg-transparent text-gray-600 placeholder-gray-300" placeholder="${el.placeholder || 'คำตอบของคุณ...'}" disabled>`;
                } else if (el.type === 'textarea') {
                    content +=
                        `<textarea class="w-full border border-gray-300 rounded-md p-3 bg-gray-50 text-gray-600 placeholder-gray-300" rows="3" placeholder="${el.placeholder || 'คำตอบของคุณ...'}" disabled></textarea>`;
                } else if (el.type === 'select') {
                    // Render options for select from el.options
                    const selOpts = (el.options || []).length ? (el.options || []).map(o => `<option>${o}</option>`)
                        .join('') : '<option>กรุณาเลือก...</option>';
                    content +=
                        `<div class="relative"><select class="w-full border border-gray-300 rounded-md py-2 px-3 bg-white appearance-none" disabled>${selOpts}</select><i data-lucide="chevron-down" class="absolute right-3 top-3 w-4 h-4 text-gray-400"></i></div>`;
                } else if (el.type === 'multiselect') {
                    const msOpts = (el.options || []).length ? (el.options || []).map(o => `<option>${o}</option>`)
                        .join('') : '<option>ตัวเลือก 1</option><option>ตัวเลือก 2</option>';
                    content +=
                        `<div class="relative"><select class="w-full border border-gray-300 rounded-md py-2 px-3 bg-white appearance-none" multiple disabled>${msOpts}</select></div>`;
                } else if (el.type === 'radio') {
                    // Render radio options
                    content += `<div class="space-y-3">`;
                    (el.options || []).forEach(function(opt) {
                        content +=
                            `<div class="flex items-center gap-3"><div class="w-5 h-5 rounded-full border border-gray-300 flex items-center justify-center"></div><span class="text-gray-600">${opt}</span></div>`;
                    });
                    content += `</div>`;
                } else if (el.type === 'checkbox') {
                    // Render checkbox options
                    content += `<div class="space-y-3">`;
                    (el.options || []).forEach(function(opt) {
                        content +=
                            `<div class="flex items-center gap-3"><div class="w-5 h-5 rounded border border-gray-300 flex items-center justify-center"></div><span class="text-gray-600">${opt}</span></div>`;
                    });
                    content += `</div>`;
                } else if (el.type === 'image') {
                    // If this image element is display-only (designer just pasted images), render as gallery without inputs
                    if (el.displayOnly) {
                        if (el.options && el.options.length) {
                            let imgs = el.options.map((src, i) => `
                        <div class="block">
                          <div class="aspect-video rounded border overflow-hidden">
                            <img src="${src}" alt="${el.alt||''}" class="w-full h-full object-cover" />
                          </div>
                        </div>
                      `).join('');
                            content += `<div class="grid grid-cols-3 gap-3">${imgs}</div>`;
                            if (el.caption) content +=
                                `<div class="text-sm text-gray-500 mt-2">${el.caption}</div>`;
                        } else {
                            content +=
                                `<div class="grid grid-cols-2 gap-4"><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
                        }
                    } else {
                        // image picker (respondent chooses one) — show as selectable radios
                        if (el.options && el.options.length) {
                            let imgs = el.options.map((src, i) => `
                        <label class="cursor-pointer block">
                          <input type="radio" name="${el.id||el.name}" value="${i}" class="sr-only peer">
                          <div class="aspect-video rounded border overflow-hidden">
                            <img src="${src}" alt="${el.alt||''}" class="w-full h-full object-cover" />
                          </div>
                        </label>
                      `).join('');
                            content += `<div class="grid grid-cols-3 gap-3">${imgs}</div>`;
                            if (el.caption) content +=
                                `<div class="text-sm text-gray-500 mt-2">${el.caption}</div>`;
                        } else {
                            content +=
                                `<div class="grid grid-cols-3 gap-4"><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
                        }
                    }
                } else if (el.type === 'video') {
                    const emb = toYouTubeEmbed(el.videoUrl || '');
                    if (emb) content +=
                        `<div class="aspect-video rounded overflow-hidden border"><iframe src="${emb}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>`;
                    else content +=
                        `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube เพื่อดูตัวอย่าง</div>`;
                } else if (el.type === 'rating') {
                    // Render rating as compact numeric chips in the builder preview
                    let chips = '';
                    for (let i = 1; i <= (el.max || 5); i++) {
                        chips +=
                            `<div class="px-1"><div class="w-12 h-12 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 font-medium">${i}</div></div>`;
                    }
                    content += `<div class="flex items-center justify-center gap-3">${chips}</div>`;
                } else if (el.type === 'slider') {
                    content +=
                        `<div class="w-full pt-4 pb-2"><div class="h-2 bg-gray-200 rounded-full relative"><div class="absolute left-1/2 w-4 h-4 bg-blue-600 rounded-full -top-1 border-2 border-white shadow"></div></div><div class="flex justify-between text-xs text-gray-400 mt-2"><span>${el.min || 0}</span><span>${el.max || 100}</span></div></div>`;
                } else if (el.type === 'boolean') {
                    content +=
                        `<div class="flex items-center gap-6"><label class="flex items-center gap-2"><div class="w-5 h-5 rounded-full border border-gray-300"></div> <span>${el.trueLabel || 'ใช่'}</span></label><label class="flex items-center gap-2"><div class="w-5 h-5 rounded-full border border-gray-300"></div> <span>${el.falseLabel || 'ไม่ใช่'}</span></label></div>`;
                } else if (el.type === 'file') {
                    content +=
                        `<div class="border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-400 bg-gray-50"><i data-lucide="upload-cloud" class="w-8 h-8 mb-2"></i><span>ลากไฟล์มาวาง หรือ คลิกเพื่ออัปโหลด</span></div>`;
                } else if (el.type === 'ranking') {
                    content += `<div class="space-y-2">`;
                    (el.options || ['Item A', 'Item B', 'Item C']).forEach((opt, i) => {
                        content +=
                            `<div class="flex items-center gap-3 p-3 bg-gray-50 border border-gray-200 rounded"><i data-lucide="grip-vertical" class="w-4 h-4 text-gray-400"></i><span class="text-gray-600">${opt}</span></div>`;
                    });
                    content += `</div>`;
                }

                content += `</div>`; // End body

                div.innerHTML = content;
                dropZone.appendChild(div);

                // If this is a heading element, wire up inline editing (single-line)
                if (el.type === 'heading') {
                    const headingNode = div.querySelector('.heading-edit');
                    if (headingNode) {
                        // Prevent Enter from creating new lines; treat Enter as finish editing
                        headingNode.addEventListener('keydown', (ev) => {
                            if (ev.key === 'Enter') {
                                ev.preventDefault();
                                headingNode.blur();
                            }
                        });

                        // Update state on input (live) so preview/json keep up-to-date
                        headingNode.addEventListener('input', (ev) => {
                            const id = headingNode.dataset.id;
                            const s = state.elements.find(x => x.id === id);
                            if (s) s.label = headingNode.textContent.trim();
                            // live update JSON/preview while typing
                            if (typeof updatePreviewAndJson === 'function') updatePreviewAndJson();
                        });

                        // On blur re-render to normalize UI and keep selection
                        headingNode.addEventListener('blur', () => {
                            const id = headingNode.dataset.id;
                            const s = state.elements.find(x => x.id === id);
                            if (s) s.label = headingNode.textContent.trim();
                            render();
                            selectElement(el.id);
                        });
                    }
                }

                // Attach dragstart to the card's drag handle so the card can be moved
                const cardHandle = div.querySelector('.drag-handle');
                if (cardHandle) {
                    cardHandle.draggable = true;
                    cardHandle.addEventListener('dragstart', (ev) => {
                        ev.dataTransfer.setData('move-card', el.id);
                        ev.dataTransfer.effectAllowed = 'move';
                        // visual cue while dragging
                        div.classList.add('opacity-50');
                    });
                    cardHandle.addEventListener('dragend', () => {
                        div.classList.remove('opacity-50');
                        document.querySelectorAll('.canvas-element.drop-over').forEach(n => n.classList
                            .remove('drop-over'));
                    });
                }

                // Only the card handle should be draggable to reduce accidental drags.
                // (the handle was already wired above). Do not make the whole card draggable.
            });
            lucide.createIcons();
            // Keep Preview and JSON modal in sync with the current design
            try {
                if (typeof updatePreviewAndJson === 'function') updatePreviewAndJson();
            } catch (err) {
                // ignore
            }
        }

        function selectElement(id) {
            selectedId = id;
            // Use recursive finder to locate element and its parent/list (supports deep nesting)
            const found = findElementRecursiveWithParent(id);
            if (!found || !found.el) {
                propertiesPanel.classList.add('hidden');
                noSelection.classList.remove('hidden');
                return;
            }

            const el = found.el;
            const parent = found.parent;
            const list = found.list;
            propertiesPanel.classList.remove('hidden');
            noSelection.classList.add('hidden');

            // Populate common fields
            propId.value = el.id;
            propLabel.value = el.label;

            // By default show placeholder group and enable required checkbox; we'll
            // override for special types like `heading` below.
            propPlaceholder.value = el.placeholder || '';
            propPlaceholderGroup.classList.remove('hidden');
            propRequired.checked = !!el.required;
            propRequired.disabled = false;

            // Options editor: only visible for choice-like controls
            if (['radio', 'checkbox', 'select', 'multiselect', 'ranking'].includes(el.type)) {
                optionsGroup.classList.remove('hidden');
                renderOptionsEditor(el);
            } else {
                optionsGroup.classList.add('hidden');
            }

            // Rating controls
            if (el.type === 'rating') {
                ratingGroup.classList.remove('hidden');
                propRatingMax.textContent = String(el.max || 5);
            } else {
                ratingGroup.classList.add('hidden');
            }

            // Slider controls
            if (el.type === 'slider') {
                sliderGroup.classList.remove('hidden');
                propSliderMin.textContent = String(el.min ?? 0);
                propSliderMax.textContent = String(el.max ?? 100);
                propSliderStep.textContent = String(el.step ?? 1);
            } else {
                sliderGroup.classList.add('hidden');
            }

            // Image upload UI
            if (el.type === 'image') {
                imageUploadGroup.classList.remove('hidden');
                el.options = el.options || [];
                propImagePreview.innerHTML = '';
                el.options.forEach((src, idx) => {
                    const wrap = document.createElement('div');
                    wrap.className = 'relative';
                    wrap.innerHTML = `<img src="${src}" class="w-full h-20 object-cover rounded border" />`;
                    const del = document.createElement('button');
                    del.type = 'button';
                    del.className = 'absolute top-1 right-1 bg-white rounded-full p-1 shadow';
                    del.innerHTML =
                        '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
                    del.addEventListener('click', (ev) => {
                        ev.stopPropagation();
                        el.options.splice(idx, 1);
                        render();
                        selectElement(el.id);
                    });
                    wrap.appendChild(del);
                    propImagePreview.appendChild(wrap);
                });
            } else {
                imageUploadGroup.classList.add('hidden');
            }

            // Video URL UI
            if (el.type === 'video') {
                videoGroup.classList.remove('hidden');
                propVideoUrl.value = el.videoUrl || '';
                // preview
                const embed = toYouTubeEmbed(el.videoUrl || '');
                propVideoPreview.innerHTML = embed ?
                    `<div class="aspect-video rounded overflow-hidden border"><iframe src="${embed}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>` :
                    `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube แล้วดูตัวอย่างที่นี่</div>`;
            } else {
                videoGroup.classList.add('hidden');
            }

            // Special handling for heading elements: headings are single-line labels
            // that do not accept answers. We hide placeholder and other irrelevant
            // controls and disable the required checkbox to avoid confusion.
            if (el.type === 'heading') {
                // hide the placeholder textarea (not relevant for headings)
                propPlaceholderGroup.classList.add('hidden');
                // ensure required is not applicable
                propRequired.checked = false;
                propRequired.disabled = true;
                // hide any groups that might have been visible
                optionsGroup.classList.add('hidden');
                ratingGroup.classList.add('hidden');
                sliderGroup.classList.add('hidden');
                imageUploadGroup.classList.add('hidden');
            }

            // Paneldynamic special handling: show panel settings
            if (el.type === 'paneldynamic') {
                panelSettingsGroup.classList.remove('hidden');
                propPanelCount.value = el.panelCount || 1;
                propPanelAllowAdd.checked = !!el.allowAdd;
                propPanelAllowRemove.checked = !!el.allowRemove;
                propPanelAddRowText.value = el.addRowText || el.addRowText === '' ? el.addRowText : (el.addRowText ?? el
                    .addRowText) || (el.addRowText = (el.addRowText || 'เพิ่มชุดคำถาม'));
            } else {
                panelSettingsGroup.classList.add('hidden');
            }

            // Wire up panel property change handlers (safe to attach repeatedly)
            propPanelCount?.addEventListener('change', (ev) => {
                const p = state.elements.find(x => x.id === selectedId || (x.templateElements && x.templateElements
                    .find(t => t.id === selectedId) && x.id));
                if (!p) return;
                p.panelCount = Math.max(1, parseInt(ev.target.value || '1'));
                render();
            });
            propPanelAllowAdd?.addEventListener('change', (ev) => {
                const p = state.elements.find(x => x.id === selectedId || (x.templateElements && x.templateElements
                    .find(t => t.id === selectedId) && x.id));
                if (!p) return;
                p.allowAdd = !!ev.target.checked;
                render();
            });
            propPanelAllowRemove?.addEventListener('change', (ev) => {
                const p = state.elements.find(x => x.id === selectedId || (x.templateElements && x.templateElements
                    .find(t => t.id === selectedId) && x.id));
                if (!p) return;
                p.allowRemove = !!ev.target.checked;
                render();
            });
            propPanelAddRowText?.addEventListener('input', (ev) => {
                const p = state.elements.find(x => x.id === selectedId || (x.templateElements && x.templateElements
                    .find(t => t.id === selectedId) && x.id));
                if (!p) return;
                p.addRowText = ev.target.value;
                render();
            });

            render();
        }

        function deleteElement(id, e) {
            if (e) e.stopPropagation();
            // Remove element from top-level or child list
            function removeById(id) {
                // check top-level
                const topIdx = state.elements.findIndex(x => x.id === id);
                if (topIdx !== -1) return state.elements.splice(topIdx, 1)[0];
                // check panel templateElements
                for (let i = 0; i < state.elements.length; i++) {
                    const e = state.elements[i];
                    if (e.templateElements && Array.isArray(e.templateElements)) {
                        const cIdx = e.templateElements.findIndex(c => c.id === id);
                        if (cIdx !== -1) return e.templateElements.splice(cIdx, 1)[0];
                    }
                    // legacy children support
                    if (e.children && Array.isArray(e.children)) {
                        const cIdx = e.children.findIndex(c => c.id === id);
                        if (cIdx !== -1) return e.children.splice(cIdx, 1)[0];
                    }
                }
                return null;
            }

            const removed = removeById(id);
            if (removed) {
                // Ensure the current page's elements reference stays in sync
                if (state.pages && state.pages[currentPageIndex]) {
                    state.pages[currentPageIndex].elements = state.elements;
                }
            }
            if (selectedId === id) selectedId = null;
            render();
            if (!selectedId) {
                propertiesPanel.classList.add('hidden');
                noSelection.classList.remove('hidden');
            }
        }

        // Move a card up or down by id
        function moveCard(id, dir, e) {
            if (e) e.stopPropagation();
            const idx = state.elements.findIndex(x => x.id === id);
            if (idx === -1) return;
            if (dir === 'up' && idx > 0) {
                const tmp = state.elements[idx - 1];
                state.elements[idx - 1] = state.elements[idx];
                state.elements[idx] = tmp;
                render();
                selectElement(id);
            } else if (dir === 'down' && idx < state.elements.length - 1) {
                const tmp = state.elements[idx + 1];
                state.elements[idx + 1] = state.elements[idx];
                state.elements[idx] = tmp;
                render();
                selectElement(id);
            }
        }

        // Move an option up/down within an element by element id and option index
        function moveOption(elId, idx, dir, ev) {
            if (ev) ev.stopPropagation();
            const el = state.elements.find(x => x.id === elId);
            if (!el || !Array.isArray(el.options)) return;
            const len = el.options.length;
            if (dir === 'up' && idx > 0) {
                const tmp = el.options[idx - 1];
                el.options[idx - 1] = el.options[idx];
                el.options[idx] = tmp;
                render();
                selectElement(elId);
            } else if (dir === 'down' && idx < len - 1) {
                const tmp = el.options[idx + 1];
                el.options[idx + 1] = el.options[idx];
                el.options[idx] = tmp;
                render();
                selectElement(elId);
            }
        }

        // Property Updates
        propLabel.addEventListener('input', (e) => {
            const el = state.elements.find(e => e.id === selectedId);
            if (el) {
                el.label = e.target.value;
                render();
            }
        });

        propPlaceholder.addEventListener('input', (e) => {
            const el = state.elements.find(e => e.id === selectedId);
            if (el) {
                el.placeholder = e.target.value;
                render();
            }
        });

        propRequired.addEventListener('change', (e) => {
            const el = state.elements.find(e => e.id === selectedId);
            if (el) {
                el.required = e.target.checked;
                render();
            }
        });

        // Helpers for panel template elements (SurveyJS-style)
        function addChildElement(parentId, type = 'text') {
            const parent = findElementRecursive(parentId);
            if (!parent) return;
            parent.templateElements = parent.templateElements || [];
            const child = {
                id: uid(),
                type,
                label: '',
                required: false,
                placeholder: '',
                options: []
            };
            // Provide sensible defaults per type so dragged-in tools show correct labels
            if (type === 'text') child.label = '';
            if (type === 'heading') {
                child.label = '';
                child.isHeading = true;
            }
            if (type === 'textarea') child.label = '';
            if (type === 'rating') {
                child.label = '';
                child.max = 5;
            }
            if (type === 'slider') {
                child.label = '';
                child.min = 0;
                child.max = 100;
                child.step = 1;
            }
            if (type === 'boolean') {
                child.label = '';
                child.trueLabel = 'ใช่';
                child.falseLabel = 'ไม่ใช่';
            }
            if (type === 'file') child.label = '';
            if (type === 'image') child.label = '';
            if (type === 'ranking') child.label = '';
            if (['radio', 'checkbox', 'select', 'multiselect', 'ranking'].includes(type)) child.options = ['ตัวเลือกที่ 1',
                'ตัวเลือกที่ 2'
            ];
            // initialize nested panel properties so panels can be added inside panels
            if (type === 'paneldynamic') {
                child.templateElements = [];
                child.panelCount = 1;
                child.addRowText = 'เพิ่มชุดคำถาม';
                child.isPanel = true;
            }
            parent.templateElements.push(child);
            render();
            selectElement(child.id);
        }

        function moveChild(parentId, childId, dir) {
            const parent = findElementRecursive(parentId);
            if (!parent || !parent.templateElements) return;
            const idx = parent.templateElements.findIndex(c => c.id === childId);
            if (idx === -1) return;
            if (dir === 'up' && idx > 0) {
                const tmp = parent.templateElements[idx - 1];
                parent.templateElements[idx - 1] = parent.templateElements[idx];
                parent.templateElements[idx] = tmp;
                render();
                selectElement(childId);
            } else if (dir === 'down' && idx < parent.templateElements.length - 1) {
                const tmp = parent.templateElements[idx + 1];
                parent.templateElements[idx + 1] = parent.templateElements[idx];
                parent.templateElements[idx] = tmp;
                render();
                selectElement(childId);
            }
        }

        function deleteChildElement(parentId, childId, ev) {
            if (ev) ev.stopPropagation();
            const parent = findElementRecursive(parentId);
            if (!parent || !parent.templateElements) return;
            const idx = parent.templateElements.findIndex(c => c.id === childId);
            if (idx !== -1) parent.templateElements.splice(idx, 1);
            render();
        }

        function duplicateChildElement(parentId, childId, ev) {
            if (ev) ev.stopPropagation();
            const parent = findElementRecursive(parentId);
            if (!parent || !parent.templateElements) return;
            const idx = parent.templateElements.findIndex(c => c.id === childId);
            if (idx === -1) return;
            const copy = JSON.parse(JSON.stringify(parent.templateElements[idx]));
            copy.id = uid();
            copy.label = (copy.label || '') + ' (Copy)';
            parent.templateElements.splice(idx + 1, 0, copy);
            render();
            selectElement(copy.id);
        }

        // When dragging an existing card into a panel in the builder,
        // clone it into the panel's templateElements instead of moving it.
        // This keeps the original card on the page and makes the panel act
        // purely as a design-time container of which tools/questions belong to it.
        function moveCardToPanel(cardId, panelId) {
            // find the source card (do not remove it)
            const src = findElementRecursive(cardId);
            if (!src) return;
            const panel = findElementRecursive(panelId);
            if (!panel) return;
            panel.templateElements = panel.templateElements || [];
            // deep clone the card (preserve shape but assign new ids recursively)
            const clone = JSON.parse(JSON.stringify(src));
            clone.id = uid();
            if (clone.templateElements && Array.isArray(clone.templateElements)) {
                clone.templateElements = reIdTemplateElements(clone.templateElements);
            }
            panel.templateElements.push(clone);
            render();
            selectElement(clone.id);
        }

        // Rating controls handlers
        if (ratingDecrease && ratingIncrease && propRatingMax) {
            ratingDecrease.addEventListener('click', (ev) => {
                ev.stopPropagation();
                const el = state.elements.find(e => e.id === selectedId);
                if (!el || el.type !== 'rating') return;
                el.max = Math.max(1, (el.max || 5) - 1);
                render();
                selectElement(el.id);
            });

            ratingIncrease.addEventListener('click', (ev) => {
                ev.stopPropagation();
                const el = state.elements.find(e => e.id === selectedId);
                if (!el || el.type !== 'rating') return;
                el.max = Math.min(10, (el.max || 5) + 1);
                render();
                selectElement(el.id);
            });
        }

        // Slider button handlers
        if (sliderGroup) {
            function updateSliderDisplays(el) {
                propSliderMin.textContent = String(el.min ?? 0);
                propSliderMax.textContent = String(el.max ?? 100);
                propSliderStep.textContent = String(el.step ?? 1);
            }

            const clampStep = (v) => Math.max(1, Math.floor(v));

            sliderMinDecrease?.addEventListener('click', (ev) => {
                ev.stopPropagation();
                const el = state.elements.find(e => e.id === selectedId);
                if (!el || el.type !== 'slider') return;
                el.min = (el.min ?? 0) - 1;
                if (el.min >= (el.max ?? 100)) el.min = (el.max ?? 100) - 1;
                render();
                selectElement(el.id);
            });

            sliderMinIncrease?.addEventListener('click', (ev) => {
                ev.stopPropagation();
                const el = state.elements.find(e => e.id === selectedId);
                if (!el || el.type !== 'slider') return;
                el.min = (el.min ?? 0) + 1;
                if (el.min >= (el.max ?? 100)) el.min = (el.max ?? 100) - 1;
                render();
                selectElement(el.id);
            });

            sliderMaxDecrease?.addEventListener('click', (ev) => {
                ev.stopPropagation();
                const el = state.elements.find(e => e.id === selectedId);
                if (!el || el.type !== 'slider') return;
                el.max = (el.max ?? 100) - 1;
                if (el.max <= (el.min ?? 0)) el.max = (el.min ?? 0) + 1;
                render();
                selectElement(el.id);
            });

            sliderMaxIncrease?.addEventListener('click', (ev) => {
                ev.stopPropagation();
                const el = state.elements.find(e => e.id === selectedId);
                if (!el || el.type !== 'slider') return;
                el.max = (el.max ?? 100) + 1;
                render();
                selectElement(el.id);
            });

            sliderStepDecrease?.addEventListener('click', (ev) => {
                ev.stopPropagation();
                const el = state.elements.find(e => e.id === selectedId);
                if (!el || el.type !== 'slider') return;
                el.step = clampStep((el.step ?? 1) - 1);
                render();
                selectElement(el.id);
            });

            sliderStepIncrease?.addEventListener('click', (ev) => {
                ev.stopPropagation();
                const el = state.elements.find(e => e.id === selectedId);
                if (!el || el.type !== 'slider') return;
                el.step = clampStep((el.step ?? 1) + 1);
                render();
                selectElement(el.id);
            });
        }

        // Dynamic options editor (replaces textarea approach)
        function renderOptionsEditor(el) {
            optionsList.innerHTML = '';
            el.options = el.options || [];
            el.options.forEach((opt, idx) => {
                const row = document.createElement('div');
                row.className = 'flex items-center gap-2 p-1 rounded';
                row.dataset.idx = idx;

                // make a dedicated drag handle (three lines) and attach dragstart to it
                const dragHandle = document.createElement('span');
                dragHandle.className = 'px-2 text-gray-400 drag-handle cursor-grab';
                dragHandle.innerHTML = '&#9776;';
                dragHandle.draggable = true;
                dragHandle.addEventListener('dragstart', (e) => {
                    e.dataTransfer.setData('text/plain', String(idx));
                    // visually mark the row being dragged
                    row.classList.add('opacity-50');
                    // set effectAllowed
                    e.dataTransfer.effectAllowed = 'move';
                });
                dragHandle.addEventListener('dragend', () => {
                    row.classList.remove('opacity-50');
                    document.querySelectorAll('#optionsList .drag-over').forEach(n => n.classList.remove(
                        'drag-over'));
                });

                // Drop/over handlers stay on the row so it can be a target
                row.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    row.classList.add('drag-over');
                });
                row.addEventListener('dragleave', () => {
                    row.classList.remove('drag-over');
                });
                row.addEventListener('drop', (e) => {
                    e.preventDefault();
                    row.classList.remove('drag-over');
                    const from = parseInt(e.dataTransfer.getData('text/plain'), 10);
                    const to = idx;
                    if (isNaN(from)) return;
                    if (from === to) return;
                    const value = el.options.splice(from, 1)[0];
                    // Compute correct insert index: if removing earlier item, target index shifts down by 1
                    let insertAt = to;
                    if (from < to) insertAt = to - 1;
                    if (insertAt < 0) insertAt = 0;
                    el.options.splice(insertAt, 0, value);
                    render();
                    selectElement(el.id);
                });

                const input = document.createElement('input');
                input.type = 'text';
                input.value = opt;
                input.className = 'w-full px-3 py-2 border border-gray-300 rounded text-sm';
                input.addEventListener('input', (e) => {
                    el.options[idx] = e.target.value;
                    render();
                });
                const del = document.createElement('button');
                del.type = 'button';
                del.className = 'px-2 py-1 bg-red-50 text-red-600 rounded text-sm';
                del.textContent = 'ลบ';
                del.addEventListener('click', (ev) => {
                    ev.stopPropagation();
                    el.options.splice(idx, 1);
                    render();
                    selectElement(el.id);
                });

                row.appendChild(dragHandle);
                row.appendChild(input);
                row.appendChild(del);
                optionsList.appendChild(row);
            });
        }

        if (addOptionBtn) {
            addOptionBtn.addEventListener('click', () => {
                const el = state.elements.find(e => e.id === selectedId);
                if (!el) return;
                el.options = el.options || [];
                el.options.push('ตัวเลือกใหม่');
                render();
                selectElement(el.id);
                setTimeout(() => {
                    const inputs = optionsList.querySelectorAll('input');
                    if (inputs.length) inputs[inputs.length - 1].focus();
                }, 50);
            });
        }

        // Handle image uploads for selected image element (upload files to server and store URLs)
        if (propImageFiles) {
            propImageFiles.addEventListener('change', async (e) => {
                const files = Array.from(e.target.files || []);
                if (!files.length) return;
                const el = state.elements.find(e => e.id === selectedId);
                if (!el) return;
                el.options = el.options || [];

                try {
                    const uploads = files.map(async (file) => {
                        const fd = new FormData();
                        fd.append('file', file);
                        const res = await fetch('/upload-media', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').content
                            },
                            body: fd
                        });
                        if (!res.ok) throw new Error('Upload failed');
                        const data = await res.json();
                        return data.url;
                    });

                    const urls = await Promise.all(uploads);
                    // Append new image URLs
                    el.options = el.options.concat(urls);
                    render();
                    selectElement(el.id);
                    propImageFiles.value = '';
                } catch (err) {
                    console.error('Upload error', err);
                    alert('เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ');
                }
            });
        }

        // Handle video URL updates (properties panel)
        if (propVideoUrl) {
            propVideoUrl.addEventListener('input', (ev) => {
                const fid = propId.value;
                const found = findElementRecursiveWithParent(fid);
                if (!found || !found.el) return;
                found.el.videoUrl = propVideoUrl.value.trim();
                const emb = toYouTubeEmbed(found.el.videoUrl || '');
                propVideoPreview.innerHTML = emb ?
                    `<div class="aspect-video rounded overflow-hidden border"><iframe src="${emb}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>` :
                    `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube เพื่อดูตัวอย่าง</div>`;
                render();
                if (typeof updatePreviewAndJson === 'function') updatePreviewAndJson();
            });
        }

        deleteBtn.addEventListener('click', () => deleteElement(selectedId));

        // Search / Filter: Toolbox (left) and Properties (right)
        const toolSearch = document.getElementById('toolSearch');
        const propSearch = document.getElementById('propSearch');

        if (toolSearch) {
            toolSearch.addEventListener('input', (e) => {
                const q = e.target.value.trim().toLowerCase();
                document.querySelectorAll('.draggable-item').forEach(item => {
                    const label = (item.textContent || '').trim().toLowerCase();
                    if (!q || label.includes(q)) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }

        if (propSearch) {
            propSearch.addEventListener('input', (e) => {
                const q = e.target.value.trim().toLowerCase();
                document.querySelectorAll('#dropZone .canvas-element').forEach(card => {
                    const h = card.querySelector('h4');
                    const txt = h ? h.textContent.trim().toLowerCase() : '';
                    if (q && txt.includes(q)) {
                        card.classList.add('ring-2', 'ring-yellow-300');
                    } else {
                        card.classList.remove('ring-2', 'ring-yellow-300');
                    }
                });
                const first = document.querySelector('#dropZone .canvas-element.ring-2');
                if (first) first.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            });
        }

        // Manage Survey Modal Logic
        const manageSurveyModal = document.getElementById('manageSurveyModal');
        const closeManageModal = document.getElementById('closeManageModal');
        const confirmSaveBtn = document.getElementById('confirmSaveBtn');
        const copyLinkBtn = document.getElementById('copyLinkBtn');
        const surveyLink = document.getElementById('surveyLink');

        // Open modal on Save button click
        document.getElementById('saveBtn').addEventListener('click', () => {
            manageSurveyModal.classList.remove('hidden');
            manageSurveyModal.classList.add('flex');
        });

        // Close modal
        if (closeManageModal) {
            closeManageModal.addEventListener('click', () => {
                manageSurveyModal.classList.add('hidden');
                manageSurveyModal.classList.remove('flex');
            });
        }

        // Copy Link
        if (copyLinkBtn) {
            copyLinkBtn.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(surveyLink.value);
                    const originalText = copyLinkBtn.textContent;
                    copyLinkBtn.textContent = 'คัดลอกแล้ว';
                    setTimeout(() => copyLinkBtn.textContent = originalText, 1500);
                } catch (err) {
                    surveyLink.select();
                    document.execCommand('copy');
                    const originalText = copyLinkBtn.textContent;
                    copyLinkBtn.textContent = 'คัดลอกแล้ว';
                    setTimeout(() => copyLinkBtn.textContent = originalText, 1500);
                }
            });
        }

        // Confirm Save (inside modal)
        if (confirmSaveBtn) {
            confirmSaveBtn.addEventListener('click', async () => {
                const title = (document.getElementById('surveyTitle').value || '').trim();
                const desc = (document.getElementById('surveyDesc').value || '').trim();

                // Client-side validations
                const maxTitle = 50;
                if (!title) {
                    alert('กรุณาใส่ชื่อแบบประเมิน');
                    return;
                }
                if (title.length > maxTitle) {
                    alert(`ชื่อต้องไม่เกิน ${maxTitle} ตัวอักษร`);
                    return;
                }

                // Walk elements/pages to ensure at least one labeled question
                let totalQuestions = 0;
                let unlabeled = 0;
                const walk = (els) => {
                    if (!els || !Array.isArray(els)) return;
                    els.forEach(el => {
                        if (!el || typeof el !== 'object') return;
                        const type = el.type || el.Type || '';
                        const isHeading = el.isHeading || el.is_heading || false;
                        const displayOnly = el.displayOnly || el.display_only || false;
                        if (type === 'paneldynamic') {
                            const tpl = el.templateElements || el.template_elements || [];
                            walk(tpl);
                            return;
                        }
                        if (isHeading || displayOnly) return;
                        totalQuestions++;
                        const label = (el.label || el.Label || '').toString().trim();
                        if (!label) unlabeled++;
                    });
                };
                if (state.pages && state.pages.length) {
                    state.pages.forEach(p => walk(p.elements || []));
                } else {
                    walk(state.elements || []);
                }
                if (totalQuestions < 1) {
                    alert('ต้องมีคำถามอย่างน้อย 1 ข้อ');
                    return;
                }
                if (unlabeled > 0) {
                    alert(`พบคำถามที่ยังไม่มีชื่อ ${unlabeled} ข้อ`);
                    return;
                }

                // Collect additional settings
                // If start date is not specified, use current time (start immediately).
                // If end date is not specified, send null to indicate indefinite/open-ended.
                const rawStart = document.getElementById('surveyStartDate') ? document.getElementById('surveyStartDate').value : '';
                const rawEnd = document.getElementById('surveyEndDate') ? document.getElementById('surveyEndDate').value : '';
                const startDate = rawStart ? new Date(rawStart).toISOString() : new Date().toISOString();
                const endDate = rawEnd ? new Date(rawEnd).toISOString() : null;
                const limit = document.getElementById('surveyLimit') ? document.getElementById('surveyLimit').value : 0;
                const role = document.getElementById('surveyRole') ? document.getElementById('surveyRole').value : null;
                const status = document.getElementById('surveyStatus') ? (document.getElementById('surveyStatus').checked ? 'active' : 'draft') : 'draft';
                const hidden = document.getElementById('surveyHidden') ? document.getElementById('surveyHidden').checked : false;

                try {
                    const res = await fetch('/save-survey', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') || {}).content || ''
                        },
                        body: JSON.stringify({
                            title,
                            description: desc,
                            pages: state.pages || undefined,
                            elements: state.elements,
                            // Send additional settings
                            startDate,
                            endDate,
                            limit,
                            role,
                            status,
                            hidden
                        })
                    });

                    // If server returned non-2xx, try to extract useful message
                    if (!res.ok) {
                        let text = '';
                        try {
                            // try JSON first
                            const j = await res.json();
                            text = j.message || JSON.stringify(j);
                        } catch (err) {
                            try { text = await res.text(); } catch (e) { text = res.statusText }
                        }
                        console.error('Save failed', res.status, text);
                        alert('เกิดข้อผิดพลาดในการบันทึก (เซิร์ฟเวอร์ตอบ: ' + res.status + ')\n' + text);
                        return;
                    }

                    // parse successful JSON response
                    let data = {};
                    try { data = await res.json(); } catch (err) { /* ignore parse errors */ }

                    alert('บันทึกแบบสอบถามเรียบร้อยแล้ว! ID: ' + (data.id || 'n/a'));

                    // Update link with real ID if available
                    if (data.id) {
                        surveyLink.value = window.location.origin + '/survey/' + data.id;
                    }

                    // Redirect to list page after successful save
                    window.location.href = "{{ route('Form.list') }}";

                } catch (e) {
                    console.error(e);
                    alert('เกิดข้อผิดพลาดในการบันทึก (ไม่สามารถเชื่อมต่อไปยังเซิร์ฟเวอร์ได้)');
                }
            });
        }

        // Preview Logic: paginated preview (show one page at a time)
        const previewModal = document.getElementById('previewModal');
        const previewPrevBtn = document.getElementById('previewPrevBtn');
        const previewNextBtn = document.getElementById('previewNextBtn');
        const previewSubmitBtn = document.getElementById('previewSubmitBtn');

        function getPreviewPages() {
            if (state.pages && state.pages.length) return state.pages.map(p => ({
                name: p.title || p.name || 'page',
                elements: p.elements || []
            }));
            return [{
                name: document.getElementById('surveyTitle').value || 'page1',
                elements: state.elements || []
            }];
        }

        let previewIndex = 0;

        function renderPreviewPage() {
            const pages = getPreviewPages();
            const page = pages[previewIndex] || {
                elements: []
            };
            document.getElementById('previewTitle').textContent = document.getElementById('surveyTitle').value;
            document.getElementById('previewDesc').textContent = document.getElementById('surveyDesc').value;
            const form = document.getElementById('previewForm');
            form.innerHTML = '';

            const ph = document.createElement('div');
            ph.className = 'mb-4';
            ph.innerHTML =
                `<h3 class="font-semibold text-gray-700 mb-2">${page.name || 'หน้าที่ ' + (previewIndex+1)}</h3>`;
            form.appendChild(ph);

            // helper to render a single element (and recurse for panels)
            function renderEl(el, prefix) {
                const div = document.createElement('div');
                div.className = 'space-y-3 mb-4';

                if (el.type === 'heading' || el.isHeading) {
                    div.innerHTML =
                        `<h3 class="text-xl font-semibold text-gray-800 mb-2 whitespace-nowrap overflow-hidden truncate">${el.label || el.name || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'}</h3>`;
                    return div;
                }

                const badgeHtml = el.displayOnly ? '' :
                    `<span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500">${prefix}</span>`;
                div.innerHTML = `
          <div class="flex items-start gap-3">
            ${badgeHtml}
            <div class="flex-1">
              <label class="block text-base font-semibold text-gray-800">${el.label || el.name || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'} ${el.required ? '<span class="text-red-500">*</span>' : ''}</label>
              ${el.placeholder ? `<p class="text-sm text-gray-500 mb-2">${el.placeholder}</p>` : ''}
            </div>
          </div>
        `;

                // primitive controls
                if (el.type === 'text') {
                    div.innerHTML +=
                        `<input type="text" class="w-full border-gray-300 rounded-md shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500" placeholder="คำตอบของคุณ...">`;
                } else if (el.type === 'textarea') {
                    div.innerHTML +=
                        `<textarea class="w-full border-gray-300 rounded-md shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500" rows="3" placeholder="คำตอบของคุณ..."></textarea>`;
                } else if (el.type === 'select') {
                    const opts = (el.options || el.choices || []).map(o => `<option>${o}</option>`).join('');
                    div.innerHTML +=
                        `<select class="w-full border-gray-300 rounded-md shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500"><option value="">กรุณาเลือก...</option>${opts}</select>`;
                } else if (el.type === 'radio') {
                    div.innerHTML += `<div class="space-y-2">` + (el.options || el.choices || []).map(opt => `
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="radio" name="${el.id||el.name}" class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <span class="text-gray-700">${opt}</span>
                        </label>
                    `).join('') + `</div>`;
                } else if (el.type === 'checkbox') {
                    div.innerHTML += `<div class="space-y-2">` + (el.options || el.choices || []).map(opt => `
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="text-gray-700">${opt}</span>
                        </label>
                    `).join('') + `</div>`;
                } else if (el.type === 'rating') {
                    let stars = '';
                    for (let i = 1; i <= (el.max || 5); i++) {
                        stars += `<label class="cursor-pointer inline-flex items-center justify-center px-1">
                            <input type="radio" name="${el.id||el.name}" value="${i}" class="sr-only peer">
                            <div class="w-12 h-12 rounded-full border-2 border-gray-200 flex items-center justify-center text-lg font-medium text-gray-600 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-600 hover:border-blue-400 transition">
                                ${i}
                            </div>
                        </label>`;
                    }
                    div.innerHTML += `<div class="flex items-center justify-center gap-3">${stars}</div>`;
                } else if (el.type === 'video') {
                    const emb = toYouTubeEmbed(el.videoUrl || '');
                    if (emb) div.innerHTML +=
                        `<div class="aspect-video rounded overflow-hidden border"><iframe src="${emb}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>`;
                    else div.innerHTML +=
                        `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube เพื่อดูตัวอย่าง</div>`;
                } else if (el.type === 'slider') {
                    div.innerHTML += `<div class="px-2 py-4">
                        <input type="range" min="${el.min||0}" max="${el.max||100}" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        <div class="flex justify-between text-sm text-gray-500 mt-2"><span>${el.min||0}</span><span>${el.max||100}</span></div>
                    </div>`;
                } else if (el.type === 'boolean') {
                    div.innerHTML += `<div class="flex gap-6">
                        <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="${el.id||el.name}" value="true" class="w-5 h-5 text-blue-600"> <span>${el.trueLabel || 'ใช่'}</span></label>
                        <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="${el.id||el.name}" value="false" class="w-5 h-5 text-blue-600"> <span>${el.falseLabel || 'ไม่ใช่'}</span></label>
                    </div>`;
                } else if (el.type === 'file') {
                    div.innerHTML +=
                        `<input type="file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>`;
                } else if (el.type === 'image') {
                    if (el.displayOnly) {
                        if (el.options && el.options.length) {
                            let imgs = el.options.map((src, i) => `
                        <div class="block">
                          <div class="aspect-video rounded border overflow-hidden">
                            <img src="${src}" alt="${el.alt||''}" class="w-full h-full object-cover" />
                          </div>
                        </div>
                      `).join('');
                            div.innerHTML += `<div class="grid grid-cols-3 gap-3">${imgs}</div>`;
                            if (el.caption) div.innerHTML += `<div class="text-sm text-gray-500 mt-2">${el.caption}</div>`;
                        } else {
                            div.innerHTML +=
                                `<div class="grid grid-cols-2 gap-4"><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
                        }
                    } else {
                        if (el.options && el.options.length) {
                            let imgs = el.options.map((src, i) => `
                        <label class="cursor-pointer block">
                          <input type="radio" name="${el.id||el.name}" value="${i}" class="sr-only peer">
                          <div class="aspect-video rounded border overflow-hidden">
                            <img src="${src}" alt="${el.alt||''}" class="w-full h-full object-cover" />
                          </div>
                        </label>
                      `).join('');
                            div.innerHTML += `<div class="grid grid-cols-3 gap-3">${imgs}</div>`;
                            if (el.caption) div.innerHTML += `<div class="text-sm text-gray-500 mt-2">${el.caption}</div>`;
                        } else {
                            div.innerHTML +=
                                `<div class="grid grid-cols-3 gap-4"><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
                        }
                    }
                } else if (el.type === 'ranking') {
                    div.innerHTML += `<div class="space-y-2 border border-gray-200 rounded p-4 bg-gray-50">` + (el
                        .options || []).map((opt, i) => `
                        <div class="flex items-center gap-3 p-3 bg-white border border-gray-200 rounded shadow-sm">
                            <span class="text-gray-400 font-bold w-6 text-center">${i+1}</span>
                            <span class="text-gray-700">${opt}</span>
                        </div>
                    `).join('') + `</div>`;
                } else if (el.type === 'paneldynamic') {
                    // Render panel instances and recurse into templateElements
                    const count = parseInt(el.panelCount || 1, 10) || 1;
                    const panelContainer = document.createElement('div');
                    panelContainer.className = 'space-y-3';
                    for (let p = 0; p < count; p++) {
                        const instWrap = document.createElement('div');
                        instWrap.className = 'p-4 bg-white border rounded-lg shadow-sm';
                        const title = document.createElement('div');
                        title.className = 'font-semibold text-gray-700 mb-3';
                        title.textContent = `${el.label || el.name || 'Panel'} ${p+1}`;
                        instWrap.appendChild(title);
                        // render children with composite numbering prefix
                        (el.templateElements || []).forEach((child, cidx) => {
                            const childIndex = (el.templateElements || []).slice(0, cidx + 1 || []).filter(x => !x
                                .isHeading && !x.displayOnly).length;
                            const childPrefix = `${prefix}.${childIndex}`;
                            const childNode = renderEl(child, childPrefix);
                            instWrap.appendChild(childNode);
                        });
                        panelContainer.appendChild(instWrap);
                    }
                    div.appendChild(panelContainer);
                }

                return div;
            }

            // render top-level elements (skip headings and display-only elements when counting)
            page.elements.forEach((el, idx) => {
                const displayIndex = (page.elements.slice(0, idx + 1) || []).filter(x => !x.isHeading && !x
                    .displayOnly).length;
                const node = renderEl(el, displayIndex);
                form.appendChild(node);
            });

            // Update navigation buttons
            const pagesCount = getPreviewPages().length;
            if (previewIndex > 0) previewPrevBtn.classList.remove('hidden');
            else previewPrevBtn.classList.add('hidden');
            if (previewIndex < pagesCount - 1) {
                previewNextBtn.classList.remove('hidden');
                previewSubmitBtn.classList.add('hidden');
            } else {
                previewNextBtn.classList.add('hidden');
                previewSubmitBtn.classList.remove('hidden');
            }
            lucide.createIcons();
        }

        document.getElementById('previewBtn').addEventListener('click', () => {
            previewIndex = 0;
            previewModal.classList.remove('hidden');
            previewModal.classList.add('flex');
            renderPreviewPage();
        });

        if (previewPrevBtn) previewPrevBtn.addEventListener('click', () => {
            if (previewIndex > 0) previewIndex -= 1;
            renderPreviewPage();
        });

        if (previewNextBtn) previewNextBtn.addEventListener('click', () => {
            const pages = getPreviewPages();
            if (previewIndex < pages.length - 1) previewIndex += 1;
            renderPreviewPage();
        });

        if (previewSubmitBtn) previewSubmitBtn.addEventListener('click', () => {
            alert('ตัวอย่าง: เมื่อส่งจริง จะส่งข้อมูลผู้ตอบ');
            previewModal.classList.add('hidden');
            previewModal.classList.remove('flex');
        });

        document.getElementById('closePreview').addEventListener('click', () => {
            previewModal.classList.add('hidden');
            previewModal.classList.remove('flex');
        });

        // JSON Modal Logic
        const jsonModal = document.getElementById('jsonModal');
        const jsonContent = document.getElementById('jsonContent');
        const viewJsonBtn = document.getElementById('viewJsonBtn');
        const copyJsonBtn = document.getElementById('copyJsonBtn');
        const closeJson = document.getElementById('closeJson');
        const closeJsonFooter = document.getElementById('closeJsonFooter');

        // Update preview modal (if open) and JSON modal content to reflect current design
        function updatePreviewAndJson() {
            try {
                if (jsonContent) jsonContent.value = buildSurveyJson();
            } catch (e) {
                // ignore JSON errors
            }

            try {
                if (previewModal && !previewModal.classList.contains('hidden')) {
                    renderPreviewPage();
                }
            } catch (e) {
                // ignore preview render errors
            }
        }

        function buildSurveyJson() {
            const title = document.getElementById('surveyTitle').value;
            const description = document.getElementById('surveyDesc').value;
            // Date behaviour: if start not provided, default to now; if end not provided, leave null (open-ended)
            const rawStart = document.getElementById('surveyStartDate') ? document.getElementById('surveyStartDate').value : '';
            const rawEnd = document.getElementById('surveyEndDate') ? document.getElementById('surveyEndDate').value : '';
            const startDate = rawStart ? new Date(rawStart).toISOString() : new Date().toISOString();
            const endDate = rawEnd ? new Date(rawEnd).toISOString() : null;

            // If pages exist, include them all; otherwise fall back to elements
            if (state.pages && state.pages.length) {
                // Normalize pages to have `name` and `elements`
                const pages = state.pages.map(p => ({
                    name: p.title || p.name || '',
                    elements: p.elements || []
                }));
                return JSON.stringify({
                    title,
                    description,
                    startDate,
                    endDate,
                    pages
                }, null, 2);
            }
            return JSON.stringify({
                title,
                description,
                startDate,
                endDate,
                elements: state.elements
            }, null, 2);
        }

        if (viewJsonBtn) {
            viewJsonBtn.addEventListener('click', () => {
                jsonContent.value = buildSurveyJson();
                jsonModal.classList.remove('hidden');
                jsonModal.classList.add('flex');
                jsonContent.select();
            });
        }

        function closeJsonModal() {
            jsonModal.classList.add('hidden');
            jsonModal.classList.remove('flex');
        }

        if (closeJson) closeJson.addEventListener('click', closeJsonModal);
        if (closeJsonFooter) closeJsonFooter.addEventListener('click', closeJsonModal);

        if (copyJsonBtn) {
            copyJsonBtn.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(jsonContent.value);
                    copyJsonBtn.textContent = 'คัดลอกแล้ว';
                    setTimeout(() => copyJsonBtn.textContent = 'คัดลอก', 1500);
                } catch (err) {
                    // fallback select
                    jsonContent.select();
                    document.execCommand('copy');
                    copyJsonBtn.textContent = 'คัดลอกแล้ว';
                    setTimeout(() => copyJsonBtn.textContent = 'คัดลอก', 1500);
                }
            });
        }
    </script>
@endsection --}}
