<!DOCTYPE html>
<html lang="th">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบบริหารการจัดการแบบประเมิน</title>
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
    @stack('css')
    <!-- <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script> -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/Layout.css') }}?v={{ time() }}">

</head>

<body class="page">

    <!-- Include Header -->
    @include('Layouts.Partials.header')

    <div class="flex pt-20 h-screen overflow-hidden"> <!-- pt-20 เพื่อเว้นที่ให้ Header, h-screen/overflow-hidden for fixed layout -->

        <!-- Include Sidebar -->
        @include('Layouts.Partials.sidebar')

        <!-- Main Content -->
        <main id="main-content"
            class="content flex-1 p-6 h-full overflow-y-auto transition-all duration-300 ease-in-out">
            <div id="content-wrapper" class="w-full mx-auto">
                @yield('content')
            </div>

        </main>
    </div>

    <!-- Sidebar visibility controlled by header hamburger + sidebar partial script -->
    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const collapseBtn = document.getElementById('sidebarCollapseBtn');
            const collapseIcon = document.getElementById('collapse-icon');
            const overlay = document.getElementById('sidebar-overlay');
            const sidebarTexts = document.querySelectorAll('.sidebar-text');

            // Function to check if the sidebar is collapsed
            function isCollapsed() {
                return sidebar.classList.contains('sidebar-collapsed');
            }

            // Function to toggle the sidebar
            function toggleSidebar(shouldExpand) {
                if (window.innerWidth >= 1024) {
                    if (shouldExpand) {
                        // Expand sidebar
                        sidebar.classList.remove('sidebar-collapsed');
                        mainContent.classList.remove('main-content-collapsed');
                        collapseIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12h3" />`; // Left arrow
                        sidebarTexts.forEach(text => text.style.display = 'inline');
                        localStorage.setItem('sidebarState', 'expanded');
                    } else {
                        // Collapse sidebar
                        sidebar.classList.add('sidebar-collapsed');
                        mainContent.classList.add('main-content-collapsed');
                        collapseIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H5" />`; // Right arrow
                        sidebarTexts.forEach(text => text.style.display = 'none');
                        localStorage.setItem('sidebarState', 'collapsed');
                    }
                    overlay.classList.add('hidden');
                } else {
                    // Mobile logic
                    if (shouldExpand) {
                        sidebar.classList.remove('-translate-x-full');
                        overlay.classList.remove('hidden');
                    } else {
                        sidebar.classList.add('-translate-x-full');
                        overlay.classList.add('hidden');
                    }
                }
            }

            // Event listener for collapse button
            if (collapseBtn) {
                collapseBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    console.log('Collapse button clicked, isCollapsed:', isCollapsed());
                    toggleSidebar(isCollapsed());
                });
            }

            // Event listener for overlay
            if (overlay) {
                overlay.addEventListener('click', function() {
                    toggleSidebar(false);
                });
            }

            // Initialize sidebar state
            function initializeSidebar() {
                const savedState = localStorage.getItem('sidebarState');
                if (window.innerWidth >= 1024) {
                    // On desktop, respect saved state or default to expanded
                    const shouldExpand = savedState !== 'collapsed';
                    toggleSidebar(shouldExpand);
                } else {
                    // On mobile, always start collapsed
                    toggleSidebar(false);
                }
            }

            initializeSidebar();
            window.addEventListener('resize', initializeSidebar);
        });
    </script>
</body>

</html>