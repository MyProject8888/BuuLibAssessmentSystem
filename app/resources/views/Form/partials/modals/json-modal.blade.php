{{-- JSON Modal --}}
<div id="jsonModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm p-4 sm:p-6">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden mx-2 sm:mx-0">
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
