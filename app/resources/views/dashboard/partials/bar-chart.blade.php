{{-- Bar Chart Component for Ranking --}}
<div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 md:p-6">
    {{-- Header --}}
    <div class="flex justify-between pb-4 mb-4 border-b border-gray-100">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-green-50 border border-green-100 flex items-center justify-center rounded-full me-3">
                <svg class="w-7 h-7 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h6"/>
                </svg>
            </div>
            <div>
                <h5 id="barTotalResponses" class="text-2xl font-semibold text-gray-900">0</h5>
                <p class="text-sm text-gray-500">จำนวนคำตอบทั้งหมด (Ranking)</p>
            </div>
        </div>
    </div>

    {{-- Question selector --}}
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4 gap-3">
        <div class="font-bold text-gray-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M3 10h14M3 16h10"/>
            </svg>
            รายงานคำตอบ (Bar Chart - Ranking)
        </div>
        <select id="barQuestionSelect" class="form-control w-full md:w-64 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">
            <option>โหลดคำถาม...</option>
        </select>
    </div>

    {{-- Chart container --}}
    <div class="relative overflow-x-auto overflow-y-hidden" style="height: 320px;">
        <div id="bar-chart" class="h-full" style="min-width: 500px;"></div>
    </div>

    {{-- Footer --}}
    <div class="grid grid-cols-1 items-center border-t border-gray-100 justify-between mt-4">
        <div class="flex justify-between items-center pt-4">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded-full bg-green-500"></span>
                    <span class="text-xs text-gray-500">ค่าเฉลี่ยลำดับ (Ranking)</span>
                </div>
            </div>
            <div class="text-xs text-gray-400" id="barQuestionType">ประเภท: Ranking</div>
        </div>
    </div>
</div>
