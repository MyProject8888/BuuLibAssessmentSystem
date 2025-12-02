@extends('Layouts.HeadLayout')

@section('title', 'สร้างแบบสำรวจ')
@push('css')
<link rel="stylesheet" href="{{ asset('css/create-survey.css') }}">
@endpush


@section('content')


<!-- Toolbar / Sub-header -->
<div class="bg-white border-b border-gray-200 h-12 flex items-center justify-between px-4 shrink-0 z-10">
    <div class="flex items-center h-full">
      <button onclick="window.location.href='/survey-list'" class="h-full px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-2">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> กลับ
      </button>
      <button class="h-full px-6 text-blue-600 bg-blue-50 border-r border-gray-200 font-bold border-b-2 border-blue-600 flex items-center gap-2">
        <i data-lucide="pen-tool" class="w-4 h-4"></i> ออกแบบ
      </button>
      <button id="previewBtn" class="h-full px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-2">
        <i data-lucide="eye" class="w-4 h-4"></i> ดูตัวอย่าง
      </button>
      <button id="viewJsonBtn" class="h-full px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-2">
        <i data-lucide="code" class="w-4 h-4"></i> ดู JSON
      </button>
    </div>
    <div>
      <button id="saveBtn" class="px-6 py-1.5 bg-white border border-blue-600 text-blue-600 hover:bg-blue-50 rounded font-medium transition flex items-center gap-2">
        <i data-lucide="save" class="w-4 h-4"></i> บันทึก
      </button>
     
    </div>
  </div>
@endsection