@extends('Layouts.MainLayout')

@section('title', 'แบบสำรวจ')
@push('css')
<link rel="stylesheet" href="{{ asset('css/list-survey.css') }}">
@endpush
<script src="https://unpkg.com/lucide@latest"></script>





@section('content')
<div class="fillter flex items-center gap-3 w-full md:w-auto justify-end">
    <InputGroup>
        <MagnifyingGlassIcon />
        <Input name="search" placeholder="Search&hellip;" aria-label="Search" />
    </InputGroup>

    <button>สร้างแบบประเมิน</button>

</div>


@endsection