<!DOCTYPE html>
<html lang="th">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบบริหารการจัดการแบบประเมิน</title>
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
     @stack('css')
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50">

    <!-- Include Header -->
    @include('Layouts.Partials.header')

    <div class="flex pt-20"> <!-- pt-20 เพื่อเว้นที่ให้ Header -->
        
        <!-- Include Sidebar -->
        @include('Layouts.Partials.sidebar')

        <!-- Main Content -->
        <main class="flex-1 ml-64 p-6 min-h-screen"> <!-- ml-64 เพื่อเว้นที่ให้ Sidebar -->
            @yield('content')
        </main>
    </div>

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
    </script>
    @stack('scripts')
</body>

</html>