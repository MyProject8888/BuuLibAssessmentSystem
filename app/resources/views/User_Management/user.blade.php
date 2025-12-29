@extends('Layouts.MainLayout')

@section('content')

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

    {{-- Table Section: แสดงตารางผู้ใช้ --}}
    <div class="p-3 sm:p-4 flex-1 flex flex-col" id="userTableSection">
        <div class="bg-white rounded-lg shadow overflow-hidden w-full">
            {{-- Table wrapper: ให้ scroll ได้ทั้งแนวตั้งและแนวนอน --}}
            <div class="overflow-x-auto overflow-y-auto" style="max-height: calc(100vh - 350px); min-height: 300px;">
                <table class="w-full text-sm text-left text-gray-700">
                {{-- Table header: หัวคอลัมน์ คงตำแหน่งด้วย sticky --}}
                <thead class="text-xs text-gray-700 uppercase bg-[#FFD700] sticky top-0 z-10">
                    <tr>
                        <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">ลำดับ</th>
                        <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">ชื่อผู้ใช้</th>
                        <th scope="col" class="px-3 sm:px-6 py-3 whitespace-nowrap">อีเมล</th>
                        <th scope="col" class="px-3 sm:px-6 py-3 whitespace-nowrap">สิทธิ</th>
                        <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">สถานะ</th>
                        <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">บัญชี</th>
                        <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">จัดการ</th>
                    </tr>
                </thead>

                {{-- Table body: include partial ที่มี rows ของตาราง --}}
                <tbody id="userTableBody">
                    @include('User_Management.user_table')
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @include('User_Management.partials.pagination')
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
        import: "{{ route('users.import') }}",
        importPreview: "{{ route('users.import.preview') }}"
    };
</script>

{{-- Load User Management JavaScript --}}
<script src="{{ asset('js/user-management.js') }}"></script>

@endsection
