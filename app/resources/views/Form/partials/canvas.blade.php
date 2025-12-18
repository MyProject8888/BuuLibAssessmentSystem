{{-- Center: Canvas --}}
<main class="flex-1 bg-[#DCE7F9] overflow-y-auto p-8 relative">
    <div class="max-w-4xl mx-auto flex flex-col gap-6 pb-20">

        {{-- Survey Title Block --}}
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

        {{-- Page Block --}}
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
            {{-- Add Question button --}}
            <div class="p-4 border-t border-gray-100 bg-gray-50 flex justify-center">
                <button id="addQuestionBtn" type="button"
                    class="w-full py-3 bg-white border border-gray-300 rounded-lg shadow-sm text-blue-600 font-semibold hover:bg-blue-50 transition flex items-center justify-center gap-2 cursor-pointer">
                    เพิ่มข้อความ <i data-lucide="more-horizontal" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

    </div>
</main>
