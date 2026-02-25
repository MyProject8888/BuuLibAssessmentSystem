{{--
/**
 * ===========================================================================================
 * ไฟล์: manage-survey-modal.blade.php
 * ===========================================================================================
 * คืออะไร: Modal จัดการการตั้งค่าแบบสอบถามก่อนบันทึก
 * 
 * ทำไมต้องมี: ให้ผู้สร้างกำหนดเงื่อนไขการเผยแพร่แบบสอบถาม เช่น
 *              - วันที่เปิด/ปิด
 *              - จำนวนคนตอบสูงสุด
 *              - กำหนดบทบาทที่ตอบได้
 *              - ซ่อน/เผยแพร่
 * 
 * มาจากไหน: เปิดจากปุ่ม "บันทึก" ใน toolbar.blade.php
 * 
 * การตั้งค่า:
 *    - surveyStartDate: วันที่เริ่มเปิดตอบ (ว่าง = เริ่มทันที)
 *    - surveyEndDate: วันที่ปิดตอบ (ว่าง = เปิดตลอด)
 *    - surveyLimit: จำนวนคนตอบสูงสุด
 *    - surveyRole: บทบาทที่ตอบได้ (ทุกคน, นักศึกษา, บุคลากร)
 *    - surveyHidden: ซ่อนแบบสอบถาม (ต้องใส่ course code)
 */
--}}

{{-- Manage Survey Modal - หน้าต่างจัดการแบบสอบถาม --}}
<div id="manageSurveyModal"
    class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm p-4 sm:p-6">
    <div class="rounded-xl shadow-2xl w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden mx-2 sm:mx-0 overflow-y-auto"
        style="background: var(--color-secondary);">
        {{-- หัว Modal --}}
        <div class="p-4 border-b flex items-center justify-between"
            style="border-color: var(--color-gray-light); background: var(--color-secondary);">
            <h3 class="font-bold text-lg" style="color: var(--color-third);">จัดการแบบประเมิน</h3>
            {{-- ปุ่มปิด (X) --}}
            <button id="closeManageModal" style="color: var(--color-gray-dark);">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        
        <div class="p-6 space-y-4">
            {{-- ส่วนที่ 1: วันที่เริ่ม/สิ้นสุด --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- วันที่เริ่ม --}}
                <div>
                    <label class="block text-xs text-gray-500 mb-1">วันที่เริ่ม</label>
                    <div class="relative">
                        <input type="datetime-local" id="surveyStartDate"
                            class="w-full rounded px-3 py-2 text-sm focus:outline-none"
                            style="border:1px solid var(--color-black);">
                    </div>
                    <p class="text-[10px] text-gray-400 mt-1">เว้นว่างไว้เพื่อใช้เวลาปัจจุบันเป็นวันที่เริ่ม
                        (เริ่มทันที)</p>
                </div>
                {{-- วันที่สิ้นสุด --}}
                <div>
                    <label class="block text-xs text-gray-500 mb-1">วันที่สิ้นสุด</label>
                    <div class="relative">
                        <input type="datetime-local" id="surveyEndDate"
                            class="w-full rounded px-3 py-2 text-sm focus:outline-none"
                            style="border:1px solid var(--color-black);">
                    </div>
                    <p class="text-[10px] text-gray-400 mt-1">เว้นว่างไว้หากต้องการให้แบบประเมินไม่มีกำหนด (เปิดเรื่อยๆ)
                    </p>
                </div>
            </div>

            {{-- ส่วนที่ 2: จำกัดจำนวน/บทบาท --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- จำกัดจำนวนคนตอบ --}}
                <div>
                    <label class="block text-xs text-gray-500 mb-1">จำกัดจำนวน</label>
                    <input type="number" id="surveyLimit" value="100"
                        class="w-full rounded px-3 py-2 text-sm focus:outline-none text-center"
                        style="border:1px solid var(--color-black);">
                </div>
                {{-- บทบาทที่ตอบได้ --}}
                <div>
                    <label class="block text-xs text-gray-500 mb-1">บทบาท</label>
                    <select id="surveyRole" class="w-full rounded px-3 py-2 text-sm focus:outline-none"
                        style="border:1px solid var(--color-black); background: var(--color-secondary); color: var(--color-black)">
                        <option value="all">ทุกคน</option>
                        {{-- ดึงรายการ Role จาก database --}}
                        @php
                        $__roles = $roles ?? \App\Models\Role::all();
                        @endphp
                        @forelse($__roles as $r)
                        <option value="{{ $r->Role_name }}">{{ $r->Role_name }}</option>
                        @empty
                        {{-- ถ้าไม่มี role แสดง comment ไว้ --}}
                        @endforelse
                    </select>
                </div>
            </div>
            @php
                $__currentRoleName = optional(Auth::user()->role)->Role_name ?? null;
            @endphp
            @if($__currentRoleName === 'Super Admin')
            @php
                $__selectedOwnerId = isset($formModel) ? ($formModel->User_id ?? optional(Auth::user())->User_id) : optional(Auth::user())->User_id;
                $__selectedOwnerName = isset($formModel) && $formModel->user ? $formModel->user->User_name : optional(Auth::user())->User_name;
                // Fallback lookup if name is missing but ID exists
                if (!$__selectedOwnerName && $__selectedOwnerId) {
                     $__u = \App\Models\User::find($__selectedOwnerId);
                     if($__u) $__selectedOwnerName = $__u->User_name;
                }
            @endphp
            <div class="mt-2 relative" id="ownerDropdownContainer">
                <label class="block text-xs text-gray-500 mb-1">เจ้าของแบบประเมิน</label>
                {{-- Hidden input for logic script to read --}}
                <input type="hidden" id="surveyOwner" value="{{ $__selectedOwnerId }}">
                {{-- Store original owner for highlighting --}}
                <input type="hidden" id="originalSurveyOwner" value="{{ $__selectedOwnerId }}">
                
                {{-- Display Button --}}
                <button type="button" id="ownerDropdownBtn" 
                    class="w-full rounded px-3 py-2 text-sm text-left flex justify-between items-center focus:outline-none"
                    style="border:1px solid var(--color-black); background: var(--color-secondary); color: var(--color-black)">
                    <span id="ownerDisplayName" class="truncate">{{ $__selectedOwnerName ?? 'เลือกเจ้าของ' }}</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 opacity-50"></i>
                </button>

                {{-- Dropdown List --}}
                <div id="ownerDropdownList" class="hidden absolute z-50 w-full mt-1 bg-white border border-gray-200 rounded-md shadow-lg max-h-60 overflow-y-auto" style="border-color: var(--color-gray-light);">
                    <div class="p-2 sticky top-0 bg-white border-b border-gray-100">
                        <input type="text" id="ownerSearchInput" 
                            class="w-full px-3 py-1.5 text-sm border rounded focus:outline-none focus:ring-1 focus:ring-blue-500"
                            placeholder="พิมพ์ชื่อเพื่อค้นหา..." autocomplete="off">
                    </div>
                    <ul id="ownerSearchResults" class="py-1 text-sm text-gray-700">
                        <li class="px-4 py-2 text-gray-400 text-center text-xs">พิมพ์เพื่อค้นหา...</li>
                    </ul>
                </div>
            </div>
            @endif

            {{-- ส่วนที่ 3: ซ่อน/แสดง --}}
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-sm" style="color: var(--color-gray-dark)">ซ่อน</span>
                    <div class="flex items-center gap-2">
                        <i data-lucide="unlock" class="w-4 h-4 text-green-500"></i>
                        {{-- Toggle switch ซ่อน/แสดง --}}
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="surveyHidden" class="sr-only peer">
                            <div
                                class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-orange-500">
                            </div>
                        </label>
                        <i data-lucide="lock" class="w-4 h-4 text-yellow-500"></i>
                    </div>
                </div>
            </div>

            {{-- ส่วนที่ 4: Course code (แสดงเมื่อเลือกซ่อน) --}}
            <div id="surveyCourseContainer" class="mt-2 hidden">
                <label class="block text-xs text-gray-500 mb-1">รหัส/คำอธิบาย (course)</label>
                <input type="text" id="surveyCourse" maxlength="32" placeholder="กรอกรหัสเมื่อเลือกซ่อน เช่น ABC123"
                    value="{{ isset($formModel) ? ($formModel->course ?? '') : '' }}"
                    class="w-full rounded px-3 py-2 text-sm focus:outline-none"
                    style="border:1px solid var(--color-black); background: var(--color-secondary); color: var(--color-black)">
                <p class="text-[10px] text-gray-400 mt-1">กรุณากรอกข้อความสั้น ๆ จะถูกเก็บในคอลัมน์ `course`</p>
            </div>

            {{-- ส่วนที่ 5: ปุ่มบันทึก --}}
            <div class="flex gap-2">
                {{-- ปุ่มบันทึกเป็นแบบร่าง --}}
                <button id="confirmDraftBtn" class="flex-1 py-2 rounded transition font-medium"
                    style="background: var(--color-secondary); border:1px solid var(--color-black); color: var(--color-black)">แบบร่าง</button>

                {{-- ปุ่มบันทึกและเผยแพร่ --}}
                <button id="confirmSaveBtn" class="flex-1 py-2 rounded transition font-medium"
                    style="background: var(--color-third); border:1px solid var(--on-third); color: var(--on-third)">บันทึก</button>

            </div>
        </div>
    </div>
</div>
