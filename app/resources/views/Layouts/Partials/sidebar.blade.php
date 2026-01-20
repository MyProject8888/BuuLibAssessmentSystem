<aside id="sidebar"
    style="background-color: var(--color-secondary);"
    class="w-64 border-r h-[calc(100vh-5rem)] fixed left-0 top-20 flex flex-col justify-between overflow-y-auto py-4 transform -translate-x-full lg:translate-x-0 transition-all duration-500 ease-in-out z-40 pointer-events-auto"
    aria-label="Sidebar">

    <div class="px-4 space-y-3">



        <a href="{{ route('overview') }}"
            class="sidebar-nav-link flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors {{ request()->routeIs('overview') ? 'text-black font-bold border-yellow-500' : '' }}"
            style="{{ request()->routeIs('overview') ? 'background-color: var(--color-primary);' : 'background-color: var(--color-cream);' }}">

            <i data-lucide="layout-grid" class="w-5 h-5 mr-3 shrink-0"></i>

            <span class="font-bold sidebar-text">ภาพรวม</span>

        </a>



        @if(!auth()->check() || optional(auth()->user()->role)->Role_name !== 'User')
        <a href="{{ route('dashboard') }}"
            class="sidebar-nav-link flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors {{ request()->routeIs('dashboard') ? 'text-black font-bold border-yellow-500' : '' }}"
            style="{{ request()->routeIs('dashboard') ? 'background-color: var(--color-primary);' : 'background-color: var(--color-cream);' }}">

            <i data-lucide="bar-chart-3" class="w-5 h-5 mr-3 shrink-0"></i>

            <span class="font-bold sidebar-text">แดชบอร์ด</span>

        </a>
        @endif



        @if(!auth()->check() || optional(auth()->user()->role)->Role_name !== 'User')
        <a href="{{ route('Form.list') }}"
            class="sidebar-nav-link flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors {{ request()->routeIs('Form.list') || request()->routeIs('Form.subdashboard') || request()->routeIs('Form.users') ? 'text-black font-bold border-yellow-500' : '' }}"
            style="{{ request()->routeIs('Form.list') || request()->routeIs('Form.subdashboard') || request()->routeIs('Form.users') ? 'background-color: var(--color-primary);' : 'background-color: var(--color-cream);' }}">

            <i data-lucide="clipboard-list" class="w-5 h-5 mr-3 flex-shrink-0"></i>

            <span class="font-bold sidebar-text">แบบประเมิน</span>

        </a>
        @endif



        @if(auth()->check() && optional(auth()->user()->role)->Role_name === 'Super Admin')
        <a href="{{ route('users') }}"
            class="sidebar-nav-link flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors {{ (request()->routeIs('users') || request()->routeIs('users.*')) ? 'text-black font-bold border-yellow-500' : '' }}"
            style="{{ (request()->routeIs('users') || request()->routeIs('users.*')) ? 'background-color: var(--color-primary);' : 'background-color: var(--color-cream);' }}">

            <i data-lucide="users" class="w-5 h-5 mr-3 flex-shrink-0"></i>

            <span class="font-bold sidebar-text">จัดการผู้ใช้</span>

        </a>
        @endif



    </div>



    <div class="px-4 pb-6 mt-auto space-y-2">

        <a href="{{ route('logout') }}"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
            class="flex items-center justify-start px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors"
            style="background-color: var(--color-cream);">

            <i data-lucide="log-out" class="w-5 h-5 mr-2 flex-shrink-0"></i>

            <span class="font-bold sidebar-text">ออกจากระบบ</span>

        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">

            @csrf

        </form>

    </div>

</aside>



<div id="sidebar-overlay"
    class="fixed inset-0 bg-black/60 z-30 opacity-0 hidden lg:hidden pointer-events-none transition-opacity duration-300 ease-in-out">
</div>



<script>
    document.addEventListener('DOMContentLoaded', function() {

        const sidebar = document.getElementById('sidebar');

        // IMPORTANT: ใช้ id "main-content" ที่ถูกปรับแก้ใน Master Layout

        const mainContent = document.getElementById('main-content');

        const overlay = document.getElementById('sidebar-overlay');

        const sidebarOpenBtn = document.getElementById('sidebarOpenBtn');



        // Initialize Lucide Icons

        if (typeof window.recreateLucide === 'function') window.recreateLucide();



        function toggleSidebar(show) {

            // 1. Logic สำหรับการเปิด Sidebar (show === true)

            if (show) {

                // OPEN Sidebar

                sidebar.classList.remove('-translate-x-full'); // Sidebar เลื่อนเข้าสู่จอ



                // Show overlay (Mobile only)

                if (window.innerWidth < 1024) {

                    // ทำให้ Overlay ปรากฏขึ้นมาบังเนื้อหา

                    overlay.classList.remove('hidden');

                    // ใช้ setTimeout เพื่อให้ Transition ของ opacity ทำงาน (Hidden Toggle)

                    setTimeout(() => overlay.classList.add('opacity-100', 'pointer-events-auto'), 10);

                }



                // Adjust main content margin (Desktop only)

                if (window.innerWidth >= 1024) {

                    // *** (แก้ปัญหาที่พบ) *** // 1. ลบ ml-0 ที่ทำให้เนื้อหาหลักติดซ้ายสุด

                    mainContent.classList.remove('ml-0');

                    // 2. เพิ่ม lg:ml-64 เพื่อเว้นที่ให้ Sidebar (16rem)

                    mainContent.classList.add('lg:ml-64');

                }



                localStorage.setItem('sidebarState', 'open');



            } else {

                // 2. Logic สำหรับการปิด Sidebar (show === false)



                // CLOSE Sidebar

                sidebar.classList.add('-translate-x-full'); // Sidebar เลื่อนออกจากจอ



                // Hide overlay (Mobile only)

                if (window.innerWidth < 1024) {

                    // ทำให้ Overlay โปร่งใส

                    overlay.classList.remove('opacity-100', 'pointer-events-auto');

                    // ซ่อน Overlay หลัง Transition (300ms) จบ

                    setTimeout(() => overlay.classList.add('hidden'), 300);

                }



                // Reset main content margin (Desktop only)

                if (window.innerWidth >= 1024) {

                    // *** (แก้ปัญหาที่พบ) ***

                    // 1. ลบ lg:ml-64 ที่เว้นที่ให้ Sidebar

                    mainContent.classList.remove('lg:ml-64');

                    // 2. เพิ่ม ml-0 (หรือ remove lg:ml-64) เพื่อให้เนื้อหาหลักขยายเต็มจอ

                    mainContent.classList.add('ml-0');

                }



                localStorage.setItem('sidebarState', 'closed');

            }

        }



        // --- Event Handlers ---



        // 1. Hamburger Button (Toggle)

        if (sidebarOpenBtn) {

            sidebarOpenBtn.addEventListener('click', function(e) {

                e.preventDefault();

                // ถ้ามี -translate-x-full แปลว่าซ่อนอยู่ ให้เปิด (show=true)

                const isHidden = sidebar.classList.contains('-translate-x-full');

                toggleSidebar(isHidden);

            });

        }



        // 2. Overlay Click (Close on mobile)

        if (overlay) {

            overlay.addEventListener('click', function() {

                if (window.innerWidth < 1024) {

                    toggleSidebar(false);

                }

            });

        }



        // --- Initial Load State ---

        function setInitialState() {

            const savedState = localStorage.getItem('sidebarState');



            if (window.innerWidth >= 1024) {

                // Desktop: ตรวจสอบสถานะที่ควรจะเป็น

                if (savedState === 'closed') {

                    // ถ้าถูกสั่งปิด:

                    sidebar.classList.add('-translate-x-full');

                    mainContent.classList.add('ml-0');

                    mainContent.classList.remove('lg:ml-64');

                } else {

                    // ถ้าถูกสั่งเปิด (หรือเป็นค่าเริ่มต้น):

                    sidebar.classList.remove('-translate-x-full');

                    mainContent.classList.remove('ml-0'); // ลบ ml-0

                    mainContent.classList.add('lg:ml-64'); // เพิ่ม lg:ml-64

                }



                // ซ่อน overlay บน desktop เสมอ

                overlay.classList.add('hidden');



            } else {

                // Mobile: ปิดเสมอเป็นค่าเริ่มต้น

                toggleSidebar(false);

            }

        }



        // Call initial state on load

        setInitialState();



        // Handle window resize (เพื่อปรับ layout เมื่อเปลี่ยนขนาดจอ)

        let resizeTimeout;

        window.addEventListener('resize', function() {

            clearTimeout(resizeTimeout);

            resizeTimeout = setTimeout(setInitialState, 100);

        });

    });
</script>
