@extends('Layouts.MainLayout')
@section('content')
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4">ยินดีต้อนรับสู่ระบบจัดการแบบประเมิน</h2>
        <p class="text-gray-700">คุณได้เข้าสู่ระบบเรียบร้อยแล้ว!</p>
    </div>
    {{ $tests }}
    {{ Auth::user()->Role->Role_name }}
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="text-white bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg">
            ออกจากระบบ
        </button>
    </form>
@endsection
