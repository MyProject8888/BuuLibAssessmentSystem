@extends('Layouts.HomeLayout')

@section('title', 'สร้างแบบสำรวจ')

@section('content')


<!-- Toolbar / Sub-header -->
<div>
    <div>
        <button><i data-lucide="arrow-left" class="w-4 h-4"></i> กลับ</button>
        <button><i data-lucide="pen-tool" class="w-4 h-4"></i> ออกแบบ</button>
    </div>
</div>
@endsection


@push('css')
<link rel="stylesheet" href="{{ asset('css/create-survey.css') }}">
@endpush