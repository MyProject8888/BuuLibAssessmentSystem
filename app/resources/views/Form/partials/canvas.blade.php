{{-- Center: Canvas --}}
<main class="flex-1 bg-[#DCE7F9] overflow-y-auto p-4 sm:p-8 relative">
    <div class="max-w-4xl mx-auto flex flex-col gap-4 sm:gap-6 pb-24 lg:pb-20">

        {{-- Survey Title Block --}}
        <div class="bg-white rounded-lg border border-blue-200 shadow-sm p-0 overflow-hidden">
            <div class="h-2 bg-blue-600 w-full"></div>
            <div class="p-4 sm:p-6">
                <input type="text" id="surveyTitle"
                    class="w-full text-xl sm:text-2xl font-bold text-gray-800 border-b border-transparent hover:border-gray-300 focus:border-blue-500 focus:outline-none transition px-2 py-1 mb-2"
                    placeholder="ชื่อแบบสำรวจ">
                <input type="text" id="surveyDesc"
                    class="w-full text-gray-500 border-b border-transparent hover:border-gray-300 focus:border-blue-500 focus:outline-none transition px-2 py-1"
                    placeholder="คำอธิบาย">
            </div>
        </div>

        {{-- Page Block --}}
        <div class="bg-white rounded-lg border border-blue-200 shadow-sm p-0 overflow-hidden">
            <div class="p-3 sm:p-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-0 bg-gray-50">
                <div class="flex items-center gap-2 sm:gap-4 flex-wrap">
                    <h3 id="pageTitle" class="font-semibold text-gray-700 text-sm sm:text-base">หน้าที่ 1</h3>
                    <div id="pagesBar" class="flex items-center gap-1 sm:gap-2 flex-wrap"></div>
                </div>
                <div class="flex items-center gap-2 sm:gap-4">
                    <span class="text-xs text-gray-400 hidden sm:inline">คำอธิบาย</span>
                    <button id="addPageBtn" type="button"
                        class="px-2 sm:px-3 py-1 bg-white border border-gray-300 rounded text-xs sm:text-sm text-blue-600 hover:bg-blue-50 cursor-pointer">+
                        เพิ่มหน้า</button>
                </div>
            </div>
            <div id="dropZone" class="p-4 sm:p-6 min-h-[200px] sm:min-h-[300px] flex flex-col gap-3 sm:gap-4">
                <div id="emptyState"
                    class="flex flex-col items-center justify-center h-32 sm:h-48 text-gray-400 border-2 border-dashed border-gray-200 rounded-lg bg-gray-50/50">
                    <i data-lucide="mouse-pointer-2" class="w-8 h-8 sm:w-10 sm:h-10 mb-2 opacity-50"></i>
                    <p class="text-sm sm:text-base text-center px-4">ลากคำถามมาวางที่นี่<br class="sm:hidden"><span class="text-xs text-gray-300 sm:hidden">หรือกดปุ่ม + ด้านล่าง</span></p>
                </div>
            </div>
            {{-- Add Question button --}}
            <div class="p-3 sm:p-4 border-t border-gray-100 bg-gray-50 flex justify-center">
                <button id="addQuestionBtn" type="button"
                    class="w-full py-2 sm:py-3 bg-white border border-gray-300 rounded-lg shadow-sm text-blue-600 font-semibold hover:bg-blue-50 transition flex items-center justify-center gap-2 cursor-pointer text-sm sm:text-base">
                    เพิ่มข้อความ <i data-lucide="more-horizontal" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

    </div>

    {{-- Mobile FAB (Floating Action Button) --}}
    <div class="fixed bottom-20 right-4 flex flex-col gap-3 lg:hidden z-30">
        {{-- Open Toolbox --}}
        <button id="fabToolbox" type="button"
            class="w-14 h-14 bg-blue-600 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-blue-700 transition active:scale-95">
            <i data-lucide="plus" class="w-6 h-6"></i>
        </button>
        {{-- Open Properties (show only when element selected) --}}
        <button id="fabProperties" type="button"
            class="w-12 h-12 bg-white text-blue-600 border border-blue-200 rounded-full shadow-lg flex items-center justify-center hover:bg-blue-50 transition active:scale-95 hidden">
            <i data-lucide="settings" class="w-5 h-5"></i>
        </button>
    </div>
</main>
