{{-- Left Sidebar: Toolbox --}}
<aside id="toolboxSidebar" class="w-72 bg-white border-r border-gray-200 flex-col shrink-0 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)] z-20 hidden lg:flex fixed lg:static inset-y-0 left-0 top-20 lg:top-auto h-[calc(100vh-5rem)] lg:h-auto">
    <div class="p-4 border-b border-gray-100">
        <div class="relative">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
            <input id="toolSearch" type="text" placeholder="search"
                class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
    </div>
    <div class="flex-1 overflow-y-auto">
        <div class="flex flex-col">
            {{-- Radio Button --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="radio">
                <i data-lucide="circle-dot" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Radio button</span>
            </div>
            {{-- Rating Scale --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="rating">
                <i data-lucide="star" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Rating Scale</span>
                <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300 ml-auto"></i>
            </div>
            {{-- Slider --}}
            {{-- <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="slider">
                <i data-lucide="sliders-horizontal" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Slider</span>
            </div> --}}
            {{-- Checkboxes --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="checkbox">
                <i data-lucide="check-square" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Checkboxes</span>
            </div>
            {{-- Dropdowns --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="select">
                <i data-lucide="chevron-down-square" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Dropdowns</span>
            </div>
            {{-- Multi-Select Dropdown --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="multiselect">
                <i data-lucide="list-plus" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Multi-Select Dropdown</span>
            </div>
            {{-- Yes/No (Boolean) --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="boolean">
                <i data-lucide="toggle-left" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Yes/No (Boolean)</span>
            </div>
            {{-- File Upload --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="file">
                <i data-lucide="upload-cloud" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">File Upload</span>
            </div>
            {{-- Image Picker --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="image">
                <i data-lucide="image" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Image Picker</span>
            </div>
            
            {{-- Ranking --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="ranking">
                <i data-lucide="list-ordered" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Ranking</span>
            </div>
           
            {{-- Single Input --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="text">
                <i data-lucide="type" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Single Input</span>
            </div>
            {{-- Long Text --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="textarea">
                <i data-lucide="align-left" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Long Text</span>
            </div>
            {{-- Display-only image --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="image_display">
                <i data-lucide="image" class="w-5 h-5 text-green-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Image (แปะรูปเฉยๆ)</span>
            </div>
            {{-- YouTube video --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="video">
                <i data-lucide="film" class="w-5 h-5 text-green-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">YouTube (วิดีโอ)</span>
            </div>
             {{-- Panel --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="paneldynamic">
                <i data-lucide="layers" class="w-5 h-5 text-green-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Panel (ชุดคำถามย่อย)</span>
            </div>
        </div>
    </div>
</aside>
