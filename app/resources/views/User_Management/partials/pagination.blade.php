{{-- ====================================================================================== --}}
{{-- Pagination Section: ส่วนแบ่งหน้าสำหรับตารางผู้ใช้ รองรับ AJAX pagination           --}}
{{-- ====================================================================================== --}}
<div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3" id="paginationContainer">
    {{-- ข้อความแสดงจำนวนรายการ: "แสดง X - Y จาก Z รายการ" --}}
    <div class="text-xs sm:text-sm text-gray-600 order-2 sm:order-1">
        แสดง {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} จาก {{ $users->total() }} รายการ
    </div>

    {{-- แสดง navigation เฉพาะเมื่อมีมากกว่า 1 หน้า --}}
    @if ($users->hasPages())
    <nav class="flex items-center gap-1 sm:gap-2 order-1 sm:order-2 flex-wrap justify-center">
        {{-- ========== ปุ่ม "ก่อนหน้า" ========== --}}
        @if ($users->onFirstPage())
        {{-- ถ้าอยู่หน้าแรก: แสดงปุ่มแบบ disabled (ไม่สามารถคลิกได้) --}}
        <span
            class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-400 bg-gray-100 rounded cursor-not-allowed">ก่อนหน้า</span>
        @else
        {{-- ถ้าไม่ใช่หน้าแรก: แสดงลิงก์ไปหน้าก่อนหน้า (ใช้ data-page สำหรับ AJAX) --}}
        <a href="javascript:void(0)" data-page="{{ $users->currentPage() - 1 }}"
            class="pagination-link px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">ก่อนหน้า</a>
        @endif

        {{-- ========== หมายเลขหน้า ========== --}}
        {{-- คำนวณช่วงหน้าที่จะแสดง: หน้าปัจจุบัน ± 1 --}}
        @php
        $start = max(1, $users->currentPage() - 1);
        $end = min($users->lastPage(), $users->currentPage() + 1);
        @endphp

        {{-- ถ้าหน้าเริ่มต้น > 1 แสดงลิงก์ไปหน้าแรกพร้อม "..." --}}
        @if($start > 1)
        <a href="javascript:void(0)" data-page="1"
            class="pagination-link px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">1</a>
        {{-- แสดง "..." ถ้ามีหน้าที่ถูกข้ามไป --}}
        @if($start > 2)
        <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
        @endif
        @endif

        {{-- วนลูปแสดงหมายเลขหน้าในช่วง $start ถึง $end --}}
        @foreach (range($start, $end) as $page)
        @if ($page == $users->currentPage())
        {{-- หน้าปัจจุบัน: แสดงแบบ highlight (พื้นสีทอง) --}}
        <span
            class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-black bg-[#FFD700] border border-[#FFD700] rounded font-medium">{{
            $page }}</span>
        @else
        {{-- หน้าอื่น: แสดงเป็นลิงก์ (ใช้ data-page สำหรับ AJAX) --}}
        <a href="javascript:void(0)" data-page="{{ $page }}"
            class="pagination-link px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{
            $page }}</a>
        @endif
        @endforeach

        {{-- ถ้าหน้าสุดท้าย < lastPage แสดง "..." พร้อมลิงก์ไปหน้าสุดท้าย --}}
        @if($end < $users->lastPage())
            @if($end < $users->lastPage() - 1)
                {{-- แสดง "..." ถ้ามีหน้าที่ถูกข้ามไป --}}
                <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
                @endif
                {{-- ลิงก์ไปหน้าสุดท้าย --}}
                <a href="javascript:void(0)" data-page="{{ $users->lastPage() }}"
                    class="pagination-link px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{
                    $users->lastPage() }}</a>
                @endif

                {{-- ========== ปุ่ม "ถัดไป" ========== --}}
                @if ($users->hasMorePages())
                {{-- ถ้ายังมีหน้าถัดไป: แสดงลิงก์ไปหน้าถัดไป (ใช้ data-page สำหรับ AJAX) --}}
                <a href="javascript:void(0)" data-page="{{ $users->currentPage() + 1 }}"
                    class="pagination-link px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">ถัดไป</a>
                @else
                {{-- ถ้าอยู่หน้าสุดท้าย: แสดงปุ่มแบบ disabled (ไม่สามารถคลิกได้) --}}
                <span
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-400 bg-gray-100 rounded cursor-not-allowed">ถัดไป</span>
                @endif
    </nav>
    @endif
</div>
