{{-- Preview Modal --}}
<div id="previewModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm p-4 sm:p-6">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden mx-2 sm:mx-0">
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
                <div class="p-4 sm:p-8">
                    <h1 id="previewTitle" class="text-xl sm:text-2xl font-bold text-gray-900 mb-2"></h1>
                    <p id="previewDesc" class="text-gray-500 mb-8 pb-6 border-b border-gray-100"></p>
                    <form id="previewForm" class="space-y-8"></form>
                </div>
                <div class="bg-gray-50 px-4 sm:px-8 py-4 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-3 sm:gap-0">
                    <span class="text-xs text-gray-400 hidden sm:block">Powered by BUU Library</span>
                    <div class="flex items-center gap-2 w-full sm:w-auto justify-center sm:justify-end">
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
