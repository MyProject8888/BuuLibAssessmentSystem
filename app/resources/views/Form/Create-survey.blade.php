@extends('Layouts.HeadLayout')

@section('title', 'จัดการแบบสำรวจ')
<title>ระบบบริหารการจัดการแบบประเมิน</title>

@push('css')
    <link rel="stylesheet" href="{{ asset('css/create-survey.css') }}?v={{ time() }}">
@endpush
<script src="https://unpkg.com/lucide@latest"></script>

@section('content')
<div class="flex flex-col h-[calc(100vh-5rem)]">
    {{-- Toolbar / Sub-header --}}
    @include('Form.partials.toolbar')

    <div class="flex-1 flex overflow-hidden">
        {{-- Left Sidebar: Toolbox --}}
        @include('Form.partials.toolbox-sidebar')

        {{-- Center Canvas --}}
        @include('Form.partials.canvas')

        {{-- Right Sidebar: Properties --}}
        @include('Form.partials.properties-sidebar')
    </div>
</div>

{{-- Modals --}}
@include('Form.partials.modals.manage-survey-modal')
@include('Form.partials.modals.preview-modal')
@include('Form.partials.modals.json-modal')

{{-- JavaScript --}}
@include('Form.partials.scripts.survey-state')
@include('Form.partials.scripts.drag-drop')
@include('Form.partials.scripts.render-helpers')
@include('Form.partials.scripts.element-operations')
@include('Form.partials.scripts.selection-properties')
@include('Form.partials.scripts.child-panel-helpers')
@include('Form.partials.scripts.skip-logic')
@include('Form.partials.scripts.preview-logic')
@include('Form.partials.scripts.json-logic')
@include('Form.partials.scripts.manage-modal-logic')

@endsection
