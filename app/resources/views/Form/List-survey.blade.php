@extends('Layouts.MainLayout')

@section('title', 'แบบสำรวจ')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/list-survey.css') }}">
@endpush
<script src="https://unpkg.com/lucide@latest"></script>





@section('content')
<div class="fillter"></div>
@endsection