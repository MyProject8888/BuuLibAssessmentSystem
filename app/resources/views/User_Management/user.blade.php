@extends('Layouts.MainLayout')

@section('content')

{{-- Loading Animation --}}
@include('Loading')

{{-- Load shared color variables (root.css) so this view uses the same palette --}}
<link rel="stylesheet" href="{{ asset('css/root.css') }}">

<style>
/* Map some local selectors and utility classes to the color variables defined in root.css.
   This ensures the page uses the centralized palette while keeping existing layout and Tailwind classes. */

/* Override Tailwind arbitrary background [#FFD700] to use --color-primary */
.bg-\[\#FFD700\], .bg-\[\#ffd700\] {
    background-color: var(--color-primary) !important;
    color: #000 !important;
}

/* Table header in preview modal */
#importPreviewHead th {
    background-color: var(--color-primary) !important;
    color: #000 !important;
}

/* Status / success and danger colors should follow variables */
.text-green-600 { color: var(--color-success) !important; }
.bg-green-50 { background-color: rgba(34,197,94,0.06) !important; }
.text-red-600 { color: var(--color-danger) !important; }

/* Modal backdrops use a semi-opaque overlay; preserve behavior but allow variable tweak */
#importUserBackdrop, #importErrorBackdrop, #importPreviewBackdrop, #importSuccessBackdrop {
    background-color: rgba(0,0,0,0.5);
}

/* Ensure primary-colored buttons using inline or custom classes follow variable */
.btn-primary {
    background-color: var(--color-primary);
    border-color: var(--color-primary);
}
</style>

<div class="mx-4 sm:mx-6 md:mx-8 my-1 flex flex-col gap-1 p-1">

    {{-- Filter Section --}}
    @include('User_Management.partials.filter-section')

    {{-- Bulk Action Bar - แสดงเมื่อเลือก user --}}
    <div id="bulkActionBar" class="hidden mx-0 sm:mx-0 px-4 py-3 bg-[#FFF8DC] border border-yellow-400 rounded-lg shadow-sm flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span class="text-gray-700 font-medium">เลือกแล้ว <span id="selectedCount" class="text-yellow-700 font-bold">0</span> รายการ</span>
            </div>
            <button type="button" onclick="clearAllSelection()"
                class="text-sm text-gray-500 hover:text-gray-700 underline">
                ล้างการเลือก
            </button>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="resetBulkSelectMode()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-medium transition-colors shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                ยกเลิก
            </button>
            <button type="button" onclick="showBulkDeleteModal()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                ลบที่เลือก
            </button>
        </div>
    </div>

    {{-- Table Section: แสดงตารางผู้ใช้ --}}
    <div class="p-3 sm:p-4 flex-1 flex flex-col">
        <div id="userTableSection">
            @include('User_Management.partials.table-with-pagination')
        </div>
    </div>
</div>

{{-- Modals --}}
@include('User_Management.partials.modal-create-user')
@include('User_Management.partials.modal-edit-user')
@include('User_Management.partials.modal-import')
@include('User_Management.partials.modal-delete')

{{-- JavaScript Configuration --}}
<script>
    // กำหนด routes สำหรับใช้ใน JavaScript
    window.csrfToken = "{{ csrf_token() }}";
    window.userRoutes = {
        index: "{{ route('users') }}",
        toggleStatus: "{{ route('users.toggleStatus', ':id') }}",
        update: "{{ route('users.update', ':id') }}",
        destroy: "{{ route('users.destroy', ':id') }}",
        import: "{{ route('users.import') }}",
        importPreview: "{{ route('users.import.preview') }}",
        bulkDestroy: "{{ route('users.bulkDestroy') }}",
        checkBeforeDelete: "{{ route('users.checkBeforeDelete', ':id') }}",
        restore: "{{ route('users.restore', ':id') }}"
    };
</script>

{{-- Load User Management JavaScript --}}
<script src="{{ asset('js/user-management.js') }}?v={{ time() }}"></script>

{{-- Lucide Icons CDN --}}
<!-- <script src="https://unpkg.com/lucide@latest"></script> -->
<script>
    // แสดง loading ทันทีเมื่อเริ่มโหลดหน้า
    document.addEventListener('DOMContentLoaded', function() {
        // ซ่อน loading เมื่อหน้าโหลดเสร็จ
        hideLoading();

        // Initialize Lucide icons after page load
        if (typeof window.recreateLucide === 'function') window.recreateLucide();
    });

    // แสดง loading ทันทีก่อน DOM โหลดเสร็จ
    showLoading();

    // ซ่อน loading เมื่อทุกอย่างโหลดเสร็จสมบูรณ์
    window.addEventListener('load', function() {
        hideLoading();
    });

    // Re-initialize icons after dynamic content changes (e.g., pagination, modals)
    if (typeof window.reinitializeLucideIcons === 'undefined') {
        window.reinitializeLucideIcons = function() {
            if (typeof window.recreateLucide === 'function') window.recreateLucide();
        };
    }
</script>

@endsection
