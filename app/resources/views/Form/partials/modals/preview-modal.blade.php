{{--
/**
 * ===========================================================================================
 * ไฟล์: preview-modal.blade.php
 * ===========================================================================================
 * คืออะไร: Modal แสดงตัวอย่างแบบสอบถาม (Preview) ก่อนเผยแพร่
 * 
 * ทำไมต้องมี: ให้ผู้สร้างเห็นว่าแบบสอบถามจะมีหน้าตาอย่างไรเมื่อผู้ตอบเห็น
 *              รวมถึงทดสอบการนำทางระหว่างหน้า และ Skip Logic
 * 
 * มาจากไหน: เปิดจากปุ่ม "ตัวอย่าง" ใน toolbar.blade.php
 *            JavaScript ใน preview-logic.blade.php จะสร้างเนื้อหา
 * 
 * โครงสร้าง:
 *    - previewTitle: ชื่อแบบสอบถาม
 *    - previewDesc: คำอธิบายแบบสอบถาม
 *    - previewForm: คำถามทั้งหมดในหน้าปัจจุบัน
 *    - Navigation buttons: ก่อนหน้า, ถัดไป, ส่งแบบสอบถาม
 */
--}}

{{-- Preview Modal - หน้าต่างดูตัวอย่าง --}}
<div id="previewModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm p-4 sm:p-6">
    <style>
        /* Shared Form Styles for Preview Modal */
        .form-control {
            display: block;
            width: 100%;
            padding: 0.625rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #1f2937; /* gray-800 */
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #d1d5db; /* gray-300 */
            border-radius: 0.5rem; /* rounded-lg */
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            appearance: none;
        }

        select.form-control:not([multiple]) {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        .form-control:focus {
            border-color: #2563eb; /* blue-600 */
            outline: 0;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); /* blue-600/10 */
        }
        
        .form-control[multiple] {
            height: auto;
            min-height: 120px;
            padding: 0.5rem;
            background-image: none;
        }
        
        .form-control[multiple] option {
            padding: 0.5rem;
            border-radius: 0.25rem;
            margin-bottom: 2px;
            cursor: pointer;
        }
        
        .form-control[multiple] option:checked {
            background-color: #eff6ff !important;
            color: #1d4ed8 !important;
            font-weight: 500;
        }

        .form-control[multiple] option:hover {
            background-color: #f3f4f6;
        }
    </style>
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden mx-2 sm:mx-0">
        {{-- หัว Modal --}}
        <div class="p-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i data-lucide="eye" class="w-4 h-4 text-blue-600"></i> ตัวอย่างแบบฟอร์ม
            </h3>
            {{-- ปุ่มปิด (X) --}}
            <button id="closePreview"
                class="p-1 hover:bg-gray-200 rounded-full transition text-gray-500 cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        
        <div class="p-0 overflow-y-auto flex-1" style="background: var(--bg-soft);">
            <div class="max-w-3xl mx-auto my-8">
                <img id="previewHeadImage" class="w-full rounded-lg border border-gray-200" alt="" style="display:none">
            </div>
            <div class="max-w-3xl mx-auto my-8 shadow-sm border border-gray-200 rounded-lg overflow-hidden mb-4 sm:mb-6" style="background: var(--color-secondary);">
                <div class="h-2 w-full" style="background-color: var(--color-third);"></div>
                <div class="p-4 sm:p-8">
                    <h1 id="previewTitle" class="text-xl sm:text-2xl font-bold text-gray-900 mb-2"></h1>
                    <p id="previewDesc" class="text-gray-500"></p>
                </div>
            </div>
            <div class="max-w-3xl mx-auto mb-8 shadow-sm border border-gray-200 rounded-lg overflow-hidden" style="background: var(--color-secondary);">
                <div class="h-2 w-full" style="background-color: var(--color-third);"></div>
                <div class="p-4 sm:p-8">
                    <form id="previewForm" class="space-y-8"></form>
                </div>
                <div class="px-4 sm:px-8 py-4 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-3 sm:gap-0" style="background: var(--color-secondary);">
                    <span class="text-xs text-gray-400 hidden sm:block">Powered by BUU Library</span>
                    <div class="flex items-center gap-2 w-full sm:w-auto justify-center sm:justify-end">
                        <button id="previewPrevBtn" type="button"
                            class="px-4 py-2 rounded text-sm hidden hover:opacity-90"
                            style="background: var(--color-secondary); border:1px solid var(--color-black); color: var(--color-black)">ก่อนหน้า</button>
                        <button id="previewNextBtn" type="button"
                            class="px-4 py-2 rounded font-medium text-sm hidden hover:opacity-90"
                            style="background: var(--color-primary); border:1px solid var(--on-primary); color: var(--on-primary)">ถัดไป</button>
                        <button id="previewSubmitBtn" type="button"
                            class="px-6 py-2 rounded font-medium text-sm hover:opacity-90"
                            style="background: var(--color-primary); border:1px solid var(--on-primary); color: var(--on-primary)">ส่งแบบสอบถาม</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
