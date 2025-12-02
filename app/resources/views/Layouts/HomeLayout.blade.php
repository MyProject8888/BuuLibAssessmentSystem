<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบลงทะเบียนเข้าร่วมฝึกอบรม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 flex flex-col h-screen overflow-hidden">

    <!-- Header -->
    @include('Layouts.Partials.header')

    <!-- Sidebar -->
    @include('Layouts.Partials.sidebar')

    <!-- Main Content -->
    <main id="main-content" class="flex-1 overflow-y-auto bg-gray-100 p-0 relative">
        <h1 class="bg-gray-800 text-white px-6 py-3 text-sm sticky top-0 z-40">หน้าแรก</h1>
        {{-- ส่วนของ search botton         --}}
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 mb-6 mt-4">
            <div class="flex flex-col md:flex-row md:items-center gap-4 flex-1 ml-4">
                <div class="relative w-full md:w-64">
                    <input
                        type="search"
                        class="block w-full p-2 pl-4 pr-10 text-sm text-gray-900 border border-gray-400 rounded bg-white focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400"
                        placeholder="ค้นหาคอร์ส" />
                    <button class="absolute inset-y-0 end-0 flex items-center pr-3 pointer-events-none text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </div>
                {{-- ส่วนของ เลือกวันที่อบรม         --}}
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-700 whitespace-nowrap">เลือกวันที่อบรม</label>
                    <input
                        type="date"
                        class="block w-full md:w-auto p-2 text-sm text-gray-900 border border-gray-400 rounded bg-white focus:ring-blue-500 focus:border-blue-500" />
                </div>
                {{-- ส่วนของ เลือกเวลา botton         --}}
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-700 whitespace-nowrap">เลือกเวลาอบรม</label>
                    <input
                        type="time"
                        class="block w-full md:w-auto p-2 text-sm text-gray-900 border border-gray-400 rounded bg-white focus:ring-blue-500 focus:border-blue-500" />
                </div>
            </div>
            {{-- ส่วนของ ปฎิทิน botton         --}}
            <div>
                <a href="#" class="inline-flex items-center justify-center px-4 py-2 bg-white border border-gray-400 rounded text-sm font-medium text-gray-700 hover:bg-gray-50 shadow-sm transition-colors whitespace-nowrap mr-4">
                    ปฏิทินการอบรม
                </a>
            </div>
        </div>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // อ้างอิงถึง Element ต่างๆ
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const contentHeader = document.getElementById('content-header'); // Content Header ที่ต้องการควบคุม

            // ตรวจสอบว่า Element หลักมีอยู่จริงหรือไม่
            if (!sidebar || !mainContent) {
                console.error("Sidebar or Main Content element not found. Please ensure IDs 'sidebar' and 'main-content' are present.");
                return;
            }

            // กำหนดคลาสของ Tailwind CSS สำหรับควบคุมการจัดวาง
            const sidebarWidthClass = 'lg:ml-64'; // Margin ของ Content หลัก เมื่อ Sidebar เปิด
            const headerLeftClass = 'lg:left-64'; // Left position ของ Header เมื่อ Sidebar เปิด
            const headerCollapsedClass = 'lg:left-0'; // Left position ของ Header เมื่อ Sidebar ปิด (ชิดซ้าย)

            let isSidebarOpen = true;

            // ฟังก์ชันกำหนดสถานะเริ่มต้นของ Sidebar
            function initializeSidebarState() {
                const isDesktop = window.innerWidth >= 1024;

                if (isDesktop) {
                    // หน้าจอใหญ่: เปิดโดย default
                    isSidebarOpen = true;
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');
                    mainContent.classList.add(sidebarWidthClass);

                    if (contentHeader) {
                        // Header ขยับไป 64 หน่วย
                        contentHeader.classList.add(headerLeftClass);
                        contentHeader.classList.remove(headerCollapsedClass);
                    }
                } else {
                    // หน้าจอเล็ก: ซ่อนโดย default
                    isSidebarOpen = false;
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.remove('translate-x-0');
                    mainContent.classList.remove(sidebarWidthClass);

                    if (contentHeader) {
                        // บนจอเล็ก Header จะมี left: 4px เสมอ (ตามคลาส left-4 ที่มีอยู่)
                        contentHeader.classList.remove(headerLeftClass);
                        contentHeader.classList.remove(headerCollapsedClass);
                    }
                }
            }

            // ฟังก์ชันหลักในการเปิด/ปิด Sidebar เมื่อกดปุ่ม
            function toggleSidebar() {
                const isDesktop = window.innerWidth >= 1024;
                isSidebarOpen = !isSidebarOpen;

                if (isSidebarOpen) {
                    // *** สถานะ: เปิด ***
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');

                    if (isDesktop) {
                        mainContent.classList.add(sidebarWidthClass);

                        if (contentHeader) {
                            // Header เปิด: ขยับไป 64 หน่วย
                            contentHeader.classList.add(headerLeftClass);
                            contentHeader.classList.remove(headerCollapsedClass);
                        }
                    }
                } else {
                    // *** สถานะ: ปิด ***
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.remove('translate-x-0');

                    mainContent.classList.remove(sidebarWidthClass);

                    if (isDesktop) {
                        if (contentHeader) {
                            // Header ปิด: ขยับมาชิดซ้าย (4 หน่วย)
                            contentHeader.classList.add(headerCollapsedClass);
                            contentHeader.classList.remove(headerLeftClass);
                        }
                    }
                }
            }

            // ผูกปุ่ม Toggle เข้ากับฟังก์ชัน
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', toggleSidebar);
            }

            // เริ่มต้นการทำงาน
            initializeSidebarState();

            // ปรับสถานะเมื่อมีการปรับขนาดหน้าจอ
            window.addEventListener('resize', initializeSidebarState);
        });

        if (dropdownToggle && dropdownMenu) {
            dropdownToggle.addEventListener('click', function() {
                dropdownMenu.classList.toggle('hidden');
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    @stack('scripts')
</body>

</html>