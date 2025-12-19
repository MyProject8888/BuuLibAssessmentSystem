{{-- Toolbar / Sub-header --}}
<div class="bg-white border-b border-gray-200 h-12 flex items-center justify-between px-1 sm:px-4 shrink-0 z-10 overflow-x-auto">
    <div class="flex items-center h-full">
        {{-- Mobile toggle for toolbox --}}
        <button id="toggleToolboxBtn"
            class="h-full px-2 sm:px-4 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer lg:hidden">
            <i data-lucide="panel-left" class="w-4 h-4"></i>
            <span class="text-xs sm:text-sm">เครื่องมือ</span>
        </button>
        <button onclick="location.href='{{ route('Form.list') }}'"
            class="h-full px-2 sm:px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> <span class="text-xs sm:text-sm">กลับ</span>
        </button>
        <button
            class="h-full px-2 sm:px-6 text-blue-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer">
            <i data-lucide="pen-tool" class="w-4 h-4"></i> <span class="text-xs sm:text-sm">ออกแบบ</span>
        </button>
        <button id="previewBtn"
            class="h-full px-2 sm:px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer">
            <i data-lucide="eye" class="w-4 h-4"></i> <span class="text-xs sm:text-sm">ตัวอย่าง</span>
        </button>
        <button id="viewJsonBtn"
            class="h-full px-2 sm:px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer">
            <i data-lucide="code" class="w-4 h-4"></i> <span class="text-xs sm:text-sm">JSON</span>
        </button>
        {{-- Mobile toggle for properties --}}
        <button id="togglePropertiesBtn"
            class="h-full px-2 sm:px-4 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer lg:hidden">
            <i data-lucide="panel-right" class="w-4 h-4"></i>
            <span class="text-xs sm:text-sm">แก้ไข</span>
        </button>
    </div>
    <div>
        <button id="saveBtn"
            class="px-2 sm:px-6 py-1.5 bg-white border border-blue-600 text-blue-600 hover:bg-blue-50 rounded font-medium transition flex items-center gap-1 cursor-pointer">
            <i data-lucide="save" class="w-4 h-4"></i> <span class="text-xs sm:text-sm">บันทึก</span>
        </button>
    </div>
</div>
