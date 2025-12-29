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
        import: "{{ route('users.import') }}",
        importPreview: "{{ route('users.import.preview') }}"
    };
</script>

{{-- Load User Management JavaScript --}}
<script src="{{ asset('js/user-management.js') }}"></script>

@endsection
