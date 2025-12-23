@extends('Layouts.HeadLayout')

@section('title', 'ทำแบบประเมินสำเร็จ')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/accept-survey.css') }}?v={{ time() }}">
@endpush

<script src="https://unpkg.com/lucide@latest"></script>
@section('content')
    <title>ทำแบบประเมินสำเร็จ</title>
    @include('Form.AlertPage._alert_content', ['variant' => $variant ?? 'accept'])
@endsection
