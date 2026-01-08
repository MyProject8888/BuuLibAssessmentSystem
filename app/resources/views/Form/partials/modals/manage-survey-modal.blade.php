{{-- Manage Survey Modal --}}
<div id="manageSurveyModal"
    class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm p-4 sm:p-6">
    <div class="rounded-xl shadow-2xl w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden mx-2 sm:mx-0 overflow-y-auto"
        style="background: var(--color-secondary);">
        <div class="p-4 border-b flex items-center justify-between"
            style="border-color: var(--color-gray-light); background: var(--color-secondary);">
            <h3 class="font-bold text-lg" style="color: var(--color-third);">จัดการแบบประเมิน</h3>
            <button id="closeManageModal" style="color: var(--color-gray-dark);">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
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

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">จำกัดจำนวน</label>
                    <input type="number" id="surveyLimit" value="100"
                        class="w-full rounded px-3 py-2 text-sm focus:outline-none text-center"
                        style="border:1px solid var(--color-black);">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">บทบาท</label>
                    <select id="surveyRole" class="w-full rounded px-3 py-2 text-sm focus:outline-none"
                        style="border:1px solid var(--color-black); background: var(--color-secondary); color: var(--color-black)">
                        <option value="all">ทุกคน</option>
                        @php
                        $__roles = $roles ?? \App\Models\Role::all();
                        @endphp
                        @forelse($__roles as $r)
                        <option value="{{ $r->Role_name }}">{{ $r->Role_name }}</option>
                        @empty
                        {{-- <option value="student">นักศึกษา</option>
                                <option value="staff">บุคลากร</option> --}}
                        @endforelse
                    </select>
                </div>
            </div>

            <div class="space-y-2">


                <div class="flex items-center justify-between">
                    <span class="text-sm" style="color: var(--color-gray-dark)">ซ่อน</span>
                    <div class="flex items-center gap-2">
                        <i data-lucide="unlock" class="w-4 h-4 text-green-500"></i>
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

            <div id="surveyCourseContainer" class="mt-2 hidden">
                <label class="block text-xs text-gray-500 mb-1">รหัส/คำอธิบาย (course)</label>
                <input type="text" id="surveyCourse" maxlength="32" placeholder="กรอกรหัสเมื่อเลือกซ่อน เช่น ABC123"
                    value="{{ isset($formModel) ? ($formModel->course ?? '') : '' }}"
                    class="w-full rounded px-3 py-2 text-sm focus:outline-none"
                    style="border:1px solid var(--color-black); background: var(--color-secondary); color: var(--color-black)">
                <p class="text-[10px] text-gray-400 mt-1">กรุณากรอกข้อความสั้น ๆ จะถูกเก็บในคอลัมน์ `course`</p>
            </div>

            <!-- <div class="relative">
                <input type="text" id="surveyLink" value="https://BuuLib001..." readonly
                    class="w-full rounded-full pl-4 pr-20 py-2 text-sm"
                    style="border:1px solid var(--color-black); color: var(--color-gray-dark); background: var(--color-gray-light)">
                <button id="copyLinkBtn" class="absolute right-1 top-1 bottom-1 px-4 rounded-full text-xs transition"
                    style="background: var(--color-third); color: var(--color-secondary)">คัดลอก</button>
            </div> -->

            <div class="flex gap-2">
                <button id="confirmDraftBtn" class="flex-1 py-2 rounded transition font-medium"
                    style="background: var(--color-secondary); border:1px solid var(--color-black); color: var(--color-black)">แบบร่าง</button>

                <button id="confirmSaveBtn" class="flex-1 py-2 rounded transition font-medium"
                    style="background: var(--color-third); border:1px solid var(--color-black); color: var(--color-secondary)">บันทึก</button>

            </div>
        </div>
    </div>
</div>