{{-- Column Chart Component for Radio, Select, Boolean, Rating --}}
<div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 md:p-6">
    {{-- Header --}}
    <div class="flex justify-between pb-4 mb-4 border-b border-gray-100">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-blue-50 border border-blue-100 flex items-center justify-center rounded-full me-3">
                <svg class="w-7 h-7 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15v4m6-6v6m6-4v4m6-6v6M3 11l6-5 6 5 5.5-5.5"/>
                </svg>
            </div>
            <div>
                <h5 id="chartTotalResponses" class="text-2xl font-semibold text-gray-900">0</h5>
                <p class="text-sm text-gray-500">จำนวนคำตอบทั้งหมด</p>
            </div>
        </div>
        <div>
            <span class="inline-flex items-center bg-green-50 border border-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded-full">
                <svg class="w-4 h-4 me-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v13m0-13 4 4m-4-4-4 4"/>
                </svg>
                <span id="chartPercentage">0%</span>
            </span>
        </div>
    </div>

    {{-- Question selector --}}
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4 gap-3">
        <div class="font-bold text-gray-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            รายงานคำตอบ (Column Chart)
        </div>
        <select id="chartQuestionSelect" class="form-control w-full md:w-64 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
            <option>โหลดคำถาม...</option>
        </select>
    </div>

    {{-- Chart container --}}
    <div class="relative overflow-x-auto overflow-y-hidden" style="height: 320px;">
        <div id="column-chart" class="h-full" style="min-width: 500px;"></div>
    </div>

    {{-- Footer --}}
    <div class="grid grid-cols-1 items-center border-t border-gray-100 justify-between mt-4">
        <div class="flex justify-between items-center pt-4">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                    <span class="text-xs text-gray-500">จำนวนคำตอบ</span>
                </div>
            </div>
            <div class="text-xs text-gray-400" id="chartQuestionType">ประเภท: -</div>
        </div>
    </div>
</div>
