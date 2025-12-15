@extends('Layouts.HeadLayout')

@section('title', 'ทำแบบประเมินสำเร็จ')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/accept-survey.css') }}?v={{ time() }}">
@endpush
<script src="https://unpkg.com/lucide@latest"></script>
@section('content')

<div class="page">
    <div class="card ">
        <h2 class="text1">ส่งแบบประเมินสำเร็จ</h1>
    </div>
</div>

@endsection