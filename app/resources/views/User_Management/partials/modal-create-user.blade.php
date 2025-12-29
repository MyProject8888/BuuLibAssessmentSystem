{{-- Create User Modal: ฟอร์มเพิ่มผู้ใช้ --}}
<div id="createUserModal" tabindex="-1" aria-hidden="true" data-modal-backdrop="static"
    class="fixed inset-0 hidden w-full overflow-x-hidden overflow-y-auto flex items-start justify-center pt-16 sm:pt-24 md:pt-32 px-2 sm:px-4"
    style="z-index: 9999; background-color: rgba(17, 24, 39, 0.5) !important;">
    <div class="relative w-full max-w-sm sm:max-w-2xl md:max-w-4xl lg:max-w-5xl mx-auto">
        <div class="relative bg-white rounded-lg shadow max-h-[85vh] overflow-y-auto">
            <!-- Close button -->
            <button type="button"
                class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center"
                data-modal-hide="createUserModal">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Close modal</span>
            </button>

            <div class="px-6 py-6 sm:px-8 sm:py-8 lg:px-10">
                <h3 class="mb-6 text-lg sm:text-xl font-bold text-gray-900">เพิ่มผู้ใช้ใหม่</h3>
                <form action="{{ route('users.store') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Username --}}
                    <div class="space-y-2">
                        <label for="User_name" class="block text-sm font-medium text-gray-700">ชื่อผู้ใช้</label>
                        <input type="text" name="User_name" id="User_name"
                            class="form-input h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="กรอกชื่อผู้ใช้" required>
                    </div>

                    {{-- Email --}}
                    <div class="space-y-2">
                        <label for="User_Email" class="block text-sm font-medium text-gray-700">อีเมล</label>
                        <input type="email" name="User_Email" id="User_Email"
                            class="form-input h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="example@email.com" required>
                    </div>

                    {{-- Password --}}
                    <div class="space-y-2">
                        <label for="User_password" class="block text-sm font-medium text-gray-700">รหัสผ่าน</label>
                        <input type="password" name="User_password" id="User_password"
                            class="form-input h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="กรอกรหัสผ่าน" required>
                    </div>

                    {{-- Role & User type (สองคอลัมน์) --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="Role_id" class="block text-sm font-medium text-gray-700">สิทธิ์การใช้งาน</label>
                            <select name="Role_id" id="Role_id"
                                class="form-select h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                required>
                                <option value="">เลือกสิทธิ์</option>
                                @foreach($roles as $role)
                                <option value="{{ $role->Role_id }}">{{ $role->Role_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label for="User_type" class="block text-sm font-medium text-gray-700">ประเภทบัญชี</label>
                            <select name="User_type" id="User_type"
                                class="form-select h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                required>
                                <option value="">เลือกประเภท</option>
                                <option value="internal">บุคคลภายใน</option>
                                <option value="external">บุคคลภายนอก</option>
                            </select>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                        class="w-full mt-6 text-black bg-[#FFD700] hover:bg-yellow-500 active:bg-yellow-600 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-semibold rounded-lg text-base py-3 transition-colors duration-200">บันทึกข้อมูล</button>
                </form>
            </div>
        </div>
    </div>
</div>
