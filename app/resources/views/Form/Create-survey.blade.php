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


  <div class="flex-1 flex overflow-hidden">
    <!-- Left Sidebar: Toolbox -->
    <aside class="w-72 bg-white border-r border-gray-200 flex flex-col shrink-0 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)] z-10">
      <div class="p-4 border-b border-gray-100">
          <div class="relative">
          <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
          <input id="toolSearch" type="text" placeholder="search" class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
      </div>
      <div class="flex-1 overflow-y-auto">
        <div class="flex flex-col">
          <!-- Tool Item -->
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="radio">
            <i data-lucide="circle-dot" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Radio Button</span>
          </div>
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="rating">
            <i data-lucide="star" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Rating Scale</span>
            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300 ml-auto"></i>
          </div>
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="slider">
            <i data-lucide="sliders-horizontal" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Slider</span>
          </div>
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="checkbox">
            <i data-lucide="check-square" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Checkboxes</span>
          </div>
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="select">
            <i data-lucide="chevron-down-square" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Dropdowns</span>
          </div>
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="multiselect">
            <i data-lucide="list-plus" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Multi-Select Dropdown</span>
          </div>
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="boolean">
            <i data-lucide="toggle-left" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Yes/No (Boolean)</span>
          </div>
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="file">
            <i data-lucide="upload-cloud" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">File Upload</span>
          </div>
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="image">
            <i data-lucide="image" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Image Picker</span>
          </div>
          <!-- Display-only image (for designers: place an image without it being a question) -->
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="image_display">
            <i data-lucide="image" class="w-5 h-5 text-green-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Image (แปะรูปเฉยๆ)</span>
          </div>
          <!-- YouTube video (display-only) -->
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="video">
            <i data-lucide="film" class="w-5 h-5 text-green-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">YouTube (วิดีโอ)</span>
          </div>
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="ranking">
            <i data-lucide="list-ordered" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Ranking</span>
          </div>
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="paneldynamic">
            <i data-lucide="layers" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Panel (ชุดคำถามย่อย)</span>
          </div>
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="text">
            <i data-lucide="type" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Single Input</span>
          </div>
          <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group" draggable="true" data-type="textarea">
            <i data-lucide="align-left" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
            <span class="text-gray-700 font-medium">Long Text</span>
          </div>
        </div>
      </div>
    </aside>

    <!-- Center: Canvas -->
    <main class="flex-1 bg-[#DCE7F9] overflow-y-auto p-8 relative">
      <div class="max-w-4xl mx-auto flex flex-col gap-6 pb-20">

        <!-- Survey Title Block -->
        <div class="bg-white rounded-lg border border-blue-200 shadow-sm p-0 overflow-hidden">
          <div class="h-2 bg-blue-600 w-full"></div>
          <div class="p-6">
            <input type="text" id="surveyTitle" class="w-full text-2xl font-bold text-gray-800 border-b border-transparent hover:border-gray-300 focus:border-blue-500 focus:outline-none transition px-2 py-1 mb-2" value="ชื่อแบบสำรวจ" placeholder="ชื่อแบบสำรวจ">
            <input type="text" id="surveyDesc" class="w-full text-gray-500 border-b border-transparent hover:border-gray-300 focus:border-blue-500 focus:outline-none transition px-2 py-1" value="คำอธิบาย" placeholder="คำอธิบาย">
          </div>
        </div>

        <!-- Page Block -->
        <div class="bg-white rounded-lg border border-blue-200 shadow-sm p-0 overflow-hidden">
          <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <div class="flex items-center gap-4">
              <h3 id="pageTitle" class="font-semibold text-gray-700">หน้าที่ 1</h3>
              <div id="pagesBar" class="flex items-center gap-2"></div>
            </div>
            <div class="flex items-center gap-4">
              <span class="text-xs text-gray-400">คำอธิบาย</span>
              <button id="addPageBtn" type="button" class="px-3 py-1 bg-white border border-gray-300 rounded text-sm text-blue-600 hover:bg-blue-50">+ เพิ่มหน้า</button>
            </div>
          </div>
          <div id="dropZone" class="p-6 min-h-[300px] flex flex-col gap-4">
            <div id="emptyState" class="flex flex-col items-center justify-center h-48 text-gray-400 border-2 border-dashed border-gray-200 rounded-lg bg-gray-50/50">
              <i data-lucide="mouse-pointer-2" class="w-10 h-10 mb-2 opacity-50"></i>
              <p>ลากคำถามมาวางที่นี่</p>
            </div>
          </div>
          <!-- Add Question Button -->
          <div class="p-4 border-t border-gray-100 bg-gray-50 flex justify-center">
            <button id="addQuestionBtn" type="button" class="w-full py-3 bg-white border border-gray-300 rounded-lg shadow-sm text-blue-600 font-semibold hover:bg-blue-50 transition flex items-center justify-center gap-2">
              เพิ่มข้อความ <i data-lucide="more-horizontal" class="w-4 h-4"></i>
            </button>
          </div>
        </div>

      </div>

      <!-- Floating Actions removed -->
    </main>

    <!-- Right Sidebar: Properties -->
    <aside class="w-80 bg-white border-l border-gray-200 flex flex-col shrink-0 shadow-[-2px_0_5px_-2px_rgba(0,0,0,0.1)] z-10">
      <div class="flex border-b border-gray-200">
        <button class="flex-1 py-3 text-sm font-semibold text-gray-800 border-b-2 border-blue-600 bg-blue-50/50">
          General
          <div class="text-[10px] font-normal text-gray-500">ทำเครื่องหมาย</div>
        </button>
        
      </div>

      <div class="p-4 border-b border-gray-100">
        <div class="relative">
          <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
          <input id="propSearch" type="text" placeholder="พิมพ์เพื่อค้นหา..." class="w-full pl-9 pr-3 py-2 bg-gray-100 border-none rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
        </div>
      </div>

      <div id="propertiesPanel" class="flex-1 overflow-y-auto p-5 hidden">
        <div class="space-y-6">
          <!-- Common Fields -->
          <div class="space-y-1">
            <label class="block text-xs font-semibold text-gray-700">ชื่อคำถาม</label>
            <input type="text" id="propId" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded text-sm text-gray-500" readonly>
            <p class="text-[10px] text-gray-400">ทำเครื่องหมาย</p>
          </div>

          <div class="space-y-1">
            <label class="block text-xs font-semibold text-gray-700">หัวข้อคำถาม</label>
            <div class="bg-gray-50 p-2 rounded border border-gray-200">
              <input type="text" id="propLabel" class="w-full bg-transparent border-none text-sm focus:ring-0 p-0" placeholder="ใส่หัวข้อคำถาม">
            </div>
            <p class="text-[10px] text-gray-400">ให้คะแนนชาไข่มุก</p>
          </div>

          <div class="space-y-1">
            <label class="block text-xs font-semibold text-gray-700">รายละเอียดคำถาม</label>
            <div id="propPlaceholderGroup" class="bg-gray-50 p-2 rounded border border-gray-200">
              <textarea id="propPlaceholder" rows="2" class="w-full bg-transparent border-none text-sm focus:ring-0 p-0 resize-none" placeholder="คำอธิบายเพิ่มเติม"></textarea>
            </div>
            <p class="text-[10px] text-gray-400">หวานเจี๊ยบ</p>
          </div>

          <!-- Options (Dynamic) -->
          <div id="optionsGroup" class="hidden space-y-2">
            <label class="block text-xs font-semibold text-gray-700">ตัวเลือก</label>
            <div id="optionsList" class="space-y-2"></div>
            <div class="flex">
              <button id="addOptionBtn" type="button" class="px-3 py-2 bg-white border border-gray-300 text-sm rounded-md text-blue-600 hover:bg-blue-50">+ เพิ่มตัวเลือก</button>
            </div>
          </div>

          <!-- Rating controls -->
          <div id="ratingGroup" class="hidden space-y-2">
            <label class="block text-xs font-semibold text-gray-700">Rating Scale</label>
            <div class="flex items-center gap-3">
              <button id="ratingDecrease" type="button" class="px-3 py-1 bg-white border border-gray-300 rounded text-sm text-gray-700">-</button>
              <div class="text-sm text-gray-700">Max: <span id="propRatingMax">5</span></div>
              <button id="ratingIncrease" type="button" class="px-3 py-1 bg-white border border-gray-300 rounded text-sm text-gray-700">+</button>
            </div>
            <p class="text-xs text-gray-400">ปรับจำนวนคะแนนสูงสุด (1-10)</p>
          </div>

          <!-- Slider controls -->
          <div id="sliderGroup" class="hidden space-y-3">
            <label class="block text-xs font-semibold text-gray-700">Slider Settings</label>
            <div class="flex items-center gap-3">
              <div class="text-sm text-gray-700">Min: <span id="propSliderMin">0</span></div>
              <button id="sliderMinDecrease" type="button" class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">-</button>
              <button id="sliderMinIncrease" type="button" class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">+</button>
            </div>
            <div class="flex items-center gap-3">
              <div class="text-sm text-gray-700">Max: <span id="propSliderMax">100</span></div>
              <button id="sliderMaxDecrease" type="button" class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">-</button>
              <button id="sliderMaxIncrease" type="button" class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">+</button>
            </div>
            <div class="flex items-center gap-3">
              <div class="text-sm text-gray-700">Step: <span id="propSliderStep">1</span></div>
              <button id="sliderStepDecrease" type="button" class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">-</button>
              <button id="sliderStepIncrease" type="button" class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">+</button>
            </div>
            <p class="text-xs text-gray-400">ปรับค่าต่ำสุด สูงสุด และขั้นตอนของ Slider</p>
          </div>

          <!-- Image upload (for image picker) -->
          <div id="imageUploadGroup" class="hidden space-y-2">
            <label class="block text-xs font-semibold text-gray-700">รูปภาพ (อัปโหลดได้หลายรูป)</label>
            <input id="propImageFiles" type="file" accept="image/*" multiple class="w-full text-sm text-gray-700">
            <div id="propImagePreview" class="grid grid-cols-4 gap-2 mt-2"></div>
          </div>

          <!-- Video (YouTube) URL -->
          <div id="videoGroup" class="hidden space-y-2">
            <label class="block text-xs font-semibold text-gray-700">YouTube URL</label>
            <input id="propVideoUrl" type="text" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded text-sm" placeholder="วางลิงก์ YouTube ที่นี่ เช่น https://youtu.be/VIDEOID">
            <div id="propVideoPreview" class="mt-2"></div>
            <p class="text-xs text-gray-400">ผู้สร้างวาง URL แล้วผู้ตอบจะสามารถดูวิดีโอได้</p>
          </div>

          <!-- Settings: keep only Required to simplify UI -->
          <div class="space-y-3 pt-4 border-t border-gray-100">
            <label class="flex items-center gap-3 cursor-pointer">
              <input type="checkbox" id="propRequired" class="w-5 h-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
              <span class="text-sm text-gray-700">ต้องการ (Required)</span>
            </label>
            <!-- Paneldynamic specific settings -->
            <div id="panelSettingsGroup" class="hidden mt-4 space-y-3">
              <label class="block text-xs font-semibold text-gray-700">Panel Settings</label>
              <div class="flex items-center gap-2">
                <label class="text-sm text-gray-600 w-32">Instances</label>
                <input id="propPanelCount" type="number" min="1" value="1" class="w-24 px-2 py-1 border border-gray-200 rounded text-sm">
              </div>
              <div class="flex items-center gap-2">
                <input id="propPanelAllowAdd" type="checkbox" class="w-5 h-5">
                <label class="text-sm text-gray-600">Allow respondent to add panels</label>
              </div>
              <div class="flex items-center gap-2">
                <input id="propPanelAllowRemove" type="checkbox" class="w-5 h-5">
                <label class="text-sm text-gray-600">Allow respondent to remove panels</label>
              </div>
              <div>
                <label class="text-sm text-gray-600">Add Button Text</label>
                <input id="propPanelAddRowText" type="text" class="w-full px-2 py-1 border border-gray-200 rounded text-sm" placeholder="เพิ่มชุดคำถาม">
              </div>
            </div>
            
          </div>

          <!-- Actions -->
          <div class="pt-6 mt-4 border-t border-gray-100">
            <button id="deleteBtn" class="w-full py-2 px-4 bg-white border border-red-200 text-red-600 hover:bg-red-50 rounded-md text-sm font-medium transition flex items-center justify-center gap-2">
              <i data-lucide="trash-2" class="w-4 h-4"></i> ลบคำถามนี้
            </button>
          </div>
        </div>
      </div>

      <div id="noSelection" class="flex-1 flex flex-col items-center justify-center text-gray-400 p-8 text-center bg-gray-50/30">
        <i data-lucide="mouse-pointer-click" class="w-12 h-12 mb-3 opacity-20"></i>
        <p class="text-sm">เลือกคำถามเพื่อแก้ไขคุณสมบัติ</p>
      </div>
    </aside>
  </div>


  <!-- Preview Modal -->
  <div id="previewModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden">
      <div class="p-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
          <i data-lucide="eye" class="w-4 h-4 text-blue-600"></i> ตัวอย่างแบบฟอร์ม
        </h3>
        <button id="closePreview" class="p-1 hover:bg-gray-200 rounded-full transition text-gray-500">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <div class="p-0 overflow-y-auto bg-gray-100 flex-1">
        <div class="max-w-2xl mx-auto my-8 bg-white shadow-sm border border-gray-200 rounded-lg overflow-hidden">
          <div class="h-2 bg-blue-600 w-full"></div>
          <div class="p-8">
            <h1 id="previewTitle" class="text-2xl font-bold text-gray-900 mb-2"></h1>
            <p id="previewDesc" class="text-gray-500 mb-8 pb-6 border-b border-gray-100"></p>
            <form id="previewForm" class="space-y-8"></form>
          </div>
          <div class="bg-gray-50 px-8 py-4 border-t border-gray-100 flex justify-between items-center">
            <span class="text-xs text-gray-400">Powered by BUU Library</span>
            <div class="flex items-center gap-2">
              <button id="previewPrevBtn" type="button" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 text-sm hidden">ก่อนหน้า</button>
              <button id="previewNextBtn" type="button" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium text-sm hidden">ถัดไป</button>
              <button id="previewSubmitBtn" type="button" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium text-sm">ส่งแบบสอบถาม</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- JSON Modal -->
  <div id="jsonModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden">
      <div class="p-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
          <i data-lucide="code" class="w-4 h-4 text-blue-600"></i> JSON ของแบบฟอร์ม
        </h3>
        <div class="flex items-center gap-2">
          <button id="copyJsonBtn" class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">คัดลอก</button>
          <button id="closeJson" class="p-1 hover:bg-gray-200 rounded-full transition text-gray-500">
            <i data-lucide="x" class="w-5 h-5"></i>
          </button>
        </div>
      </div>
      <div class="p-4 overflow-y-auto bg-gray-50 flex-1">
        <textarea id="jsonContent" class="w-full h-full min-h-[300px] p-4 text-sm font-mono bg-white border border-gray-200 rounded" readonly></textarea>
      </div>
      <div class="bg-gray-50 px-4 py-3 border-t border-gray-100 flex justify-end">
        <button id="closeJsonFooter" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50">ปิด</button>
      </div>
    </div>
  </div>


  <script>
    
  </script>
@endsection