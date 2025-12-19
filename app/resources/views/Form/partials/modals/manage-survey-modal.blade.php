{{-- Manage Survey Modal --}}
<div id="manageSurveyModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm p-4 sm:p-6">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden mx-2 sm:mx-0 overflow-y-auto">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between bg-white">
            <h3 class="font-bold text-lg text-blue-900">จัดการแบบประเมิน</h3>
            <button id="closeManageModal" class="text-gray-400 hover:text-gray-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">วันที่เริ่ม</label>
                    <div class="relative">
                        <input type="datetime-local" id="surveyStartDate"
                            class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <p class="text-[10px] text-gray-400 mt-1">เว้นว่างไว้เพื่อใช้เวลาปัจจุบันเป็นวันที่เริ่ม
                        (เริ่มทันที)</p>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">วันที่สิ้นสุด</label>
                    <div class="relative">
                        <input type="datetime-local" id="surveyEndDate"
                            class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <p class="text-[10px] text-gray-400 mt-1">เว้นว่างไว้หากต้องการให้แบบประเมินไม่มีกำหนด (เปิดเรื่อยๆ)
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">จำกัดจำนวน</label>
                    <input type="number" id="surveyLimit" value="100"
                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500 text-center">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">บทบาท</label>
                    <select id="surveyRole"
                        class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500 bg-white">
                        <option value="all">ทุกคน</option>
                        <option value="student">นักศึกษา</option>
                        <option value="staff">บุคลากร</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                {{-- <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">สถานะ:</span>
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-500">แบบร่าง</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="surveyStatus" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-500"></div>
                        </label>
                        <span class="text-sm text-green-600">ใช้งานอยู่</span>
                    </div>
                </div> --}}

                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">ซ่อน</span>
                    <div class="flex items-center gap-2">
                        <i data-lucide="lock" class="w-4 h-4 text-yellow-500"></i>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="surveyHidden" class="sr-only peer">
                            <div
                                class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600">
                            </div>
                        </label>
                        <i data-lucide="lock" class="w-4 h-4 text-yellow-500"></i>
                    </div>
                </div>
            </div>

            <div class="relative">
                <input type="text" id="surveyLink" value="https://BuuLib001..." readonly
                    class="w-full border border-gray-300 rounded-full pl-4 pr-20 py-2 text-sm text-gray-600 bg-gray-50">
                <button id="copyLinkBtn"
                    class="absolute right-1 top-1 bottom-1 bg-blue-900 text-white px-4 rounded-full text-xs hover:bg-blue-800 transition">คัดลอก</button>
            </div>

            <div class="flex gap-2">
                <button id="confirmDraftBtn"
                    class="flex-1 bg-white border border-gray-300 text-gray-700 py-2 rounded hover:bg-gray-50 transition font-medium">แบบร่าง</button>

                <button id="confirmSaveBtn"
                    class="flex-1 bg-white border border-gray-300 text-gray-700 py-2 rounded hover:bg-gray-50 transition font-medium">บันทึก</button>

            </div>
        </div>
    </div>
</div>
