{{-- Pie Chart Component for Checkbox and Multi Select --}}
<div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 md:p-6">
    {{-- Header --}}
    <div class="flex justify-between pb-4 mb-4 border-b border-gray-100">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-purple-50 border border-purple-100 flex items-center justify-center rounded-full me-3">
                <svg class="w-7 h-7 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6.025A7.5 7.5 0 1 0 17.975 14H10V6.025Z"/>
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 3v6.5H20A7.5 7.5 0 0 0 13.5 3Z"/>
                </svg>
            </div>
            <div>
                <h5 id="pieTotalResponses" class="text-2xl font-semibold text-gray-900">0</h5>
                <p class="text-sm text-gray-500">จำนวนคำตอบทั้งหมด (หลายตัวเลือก)</p>
            </div>
        </div>
        <div>
            <span class="inline-flex items-center bg-purple-50 border border-purple-100 text-purple-700 text-xs font-medium px-2 py-1 rounded-full">
                <svg class="w-4 h-4 me-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v13m0-13 4 4m-4-4-4 4"/>
                </svg>
                <span id="piePercentage">0%</span>
            </span>
        </div>
    </div>

    {{-- Question selector --}}
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4 gap-3">
        <div class="font-bold text-gray-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
            </svg>
            รายงานคำตอบ (Pie Chart - หลายตัวเลือก)
        </div>
        <select id="pieQuestionSelect" class="form-control w-full md:w-64 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all">
            <option>โหลดคำถาม...</option>
        </select>
    </div>

    {{-- Chart container --}}
    <div class="relative overflow-x-auto overflow-y-hidden" style="height: 350px;">
        <div id="pie-chart" class="h-full w-full flex items-center justify-center" style="min-width: 400px;"></div>
    </div>

    {{-- Footer --}}
    <div class="grid grid-cols-1 items-center border-t border-gray-100 justify-between mt-4">
        <div class="flex justify-between items-center pt-4">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded-full bg-purple-500"></span>
                    <span class="text-xs text-gray-500">สัดส่วนคำตอบ</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded-full bg-pink-500"></span>
                    <span class="text-xs text-gray-500">หลายตัวเลือก</span>
                </div>
            </div>
            <div class="text-xs text-gray-400" id="pieQuestionType">ประเภท: -</div>
        </div>
    </div>
</div>
