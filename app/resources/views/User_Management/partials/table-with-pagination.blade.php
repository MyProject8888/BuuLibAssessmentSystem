{{-- ====================================================================================== --}}
{{-- Table and Pagination Wrapper: ใช้สำหรับ AJAX reload ตารางผู้ใช้ทั้งหมด              --}}
{{-- ====================================================================================== --}}
<div class="bg-white rounded-lg shadow overflow-hidden w-full">
    {{-- Table wrapper: กำหนดให้ scroll ได้ทั้งแนวตั้งและแนวนอน เมื่อข้อมูลมากเกินขนาดจอ --}}
    <div class="overflow-x-auto overflow-y-auto" style="max-height: calc(100vh - 350px); min-height: 300px;">
        {{-- ตารางหลัก: ใช้ Tailwind สำหรับจัดรูปแบบ --}}
        <table class="w-full text-sm text-left text-gray-700">
            {{-- Table Header: หัวคอลัมน์ คงตำแหน่งด้วย sticky เมื่อ scroll --}}
            <thead class="text-xs text-gray-700 uppercase bg-[#FFD700] sticky top-0 z-10">
                <tr>
                    {{-- Checkbox เลือกทั้งหมด: ใช้สำหรับ bulk action (ซ่อนเริ่มต้น) --}}
                    <th id="bulkSelectHeader" scope="col" class="px-3 sm:px-4 py-3 text-center whitespace-nowrap w-12 hidden">
                        <input type="checkbox" id="selectAllUsers"
                            class="w-4 h-4 text-yellow-600 bg-gray-100 border-gray-300 rounded focus:ring-yellow-500 cursor-pointer"
                            onchange="toggleSelectAll(this)">
                    </th>
                    {{-- คอลัมน์ลำดับ --}}
                    <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">ลำดับ</th>
                    {{-- คอลัมน์ชื่อผู้ใช้ --}}
                    <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">ชื่อผู้ใช้</th>
                    {{-- คอลัมน์อีเมล --}}
                    <th scope="col" class="px-3 sm:px-6 py-3 whitespace-nowrap">อีเมล</th>
                    {{-- คอลัมน์สิทธิ์ (Role) --}}
                    <th scope="col" class="px-3 sm:px-6 py-3 whitespace-nowrap">สิทธิ</th>
                    {{-- คอลัมน์สถานะ (เปิด/ปิดใช้งาน) --}}
                    <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">สถานะ</th>
                    {{-- คอลัมน์ประเภทบัญชี (ภายใน/ภายนอก) --}}
                    <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">บัญชี</th>
                    {{-- คอลัมน์จัดการ (แก้ไข/ลบ) --}}
                    <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">จัดการ</th>
                </tr>
            </thead>

            {{-- Table Body: ข้อมูลผู้ใช้แต่ละแถว (include จากไฟล์ user_table.blade.php) --}}
            <tbody id="userTableBody">
                @include('User_Management.user_table')
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination: ส่วนแบ่งหน้า (include จากไฟล์ pagination.blade.php) --}}
@include('User_Management.partials.pagination')
