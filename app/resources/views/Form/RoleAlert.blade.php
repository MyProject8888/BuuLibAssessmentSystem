@extends('Layouts.HeadLayout')

@section('title', 'ทำแบบประเมินสำเร็จ')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/accept-survey.css') }}?v={{ time() }}">
@endpush

<script src="https://unpkg.com/lucide@latest"></script>
@section('content')
<title>ทำแบบประเมินสำเร็จ</title>
<div class="page">
    
    <div class="card ">
        <div class="i-icon">
<i data-lucide="user-lock" class="w-20 h-20 text-yellow-500"></i></div>
        <h1 class="text1">🤦‍♂️ท่านไม่มีสิทธิ์เข้าถึงแบบประเมินนี้🤦‍♀️</h1>
        <p >หากท่านต้องการเข้าถึงแบบประเมินนี้ กรุณาติดต่อผู้ดูแลระบบ</p>
<button type="button" onclick="location.href='{{ route('overview') }}'" class="text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">กลับสู่หน้าหลัก</button>
    </div>
</div>

<script>
    lucide.createIcons();
</script>

@endsection