{{-- Table and Pagination Wrapper - Used for AJAX reload --}}
<div class="bg-white rounded-lg shadow overflow-hidden w-full">
    {{-- Table wrapper: ให้ scroll ได้ทั้งแนวตั้งและแนวนอน --}}
    <div class="overflow-x-auto overflow-y-auto" style="max-height: calc(100vh - 350px); min-height: 300px;">
        <table class="w-full text-sm text-left text-gray-700">
            {{-- Table header: หัวคอลัมน์ คงตำแหน่งด้วย sticky --}}
            <thead class="text-xs text-gray-700 uppercase bg-[#FFD700] sticky top-0 z-10">
                <tr>
                    <th scope="col" class="px-3 sm:px-4 py-3 text-center whitespace-nowrap w-12">
                        <input type="checkbox" id="selectAllUsers"
                            class="w-4 h-4 text-yellow-600 bg-gray-100 border-gray-300 rounded focus:ring-yellow-500 cursor-pointer"
                            onchange="toggleSelectAll(this)">
                    </th>
                    <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">ลำดับ</th>
                    <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">ชื่อผู้ใช้</th>
                    <th scope="col" class="px-3 sm:px-6 py-3 whitespace-nowrap">อีเมล</th>
                    <th scope="col" class="px-3 sm:px-6 py-3 whitespace-nowrap">สิทธิ</th>
                    <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">สถานะ</th>
                    <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">บัญชี</th>
                    <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">จัดการ</th>
                </tr>
            </thead>

            {{-- Table body --}}
            <tbody id="userTableBody">
                @include('User_Management.user_table')
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
@include('User_Management.partials.pagination')
