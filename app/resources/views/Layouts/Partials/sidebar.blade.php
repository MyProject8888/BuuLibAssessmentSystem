<aside id="sidebar" class="w-64 bg-white border-r h-[calc(100vh-5rem)] fixed left-0 top-20 flex flex-col justify-between overflow-y-auto py-4 transition-all duration-500 ease-in-out z-40 pointer-events-auto"
    aria-label="Sidebar">
    <div class="px-4 space-y-3">

        <a href="{{ route('overview') }}" class="sidebar-nav-link flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors {{ request()->routeIs('overview') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC]' }}">
            <i data-lucide="layout-grid" class="w-5 h-5 mr-3 flex-shrink-0"></i>
            <span class="font-bold sidebar-text">ภาพรวม</span>
        </a>

        <a href="{{ route('dashboard') }}" class="sidebar-nav-link flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC]' }}">
            <i data-lucide="bar-chart-3" class="w-5 h-5 mr-3 flex-shrink-0"></i>
            <span class="font-bold sidebar-text">แดชบอร์ด</span>
        </a>

        <a href="{{ route('Form.list') }}" class="sidebar-nav-link flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors {{ request()->routeIs('Form.list') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC]' }}">
            <i data-lucide="clipboard-list" class="w-5 h-5 mr-3 flex-shrink-0"></i>
            <span class="font-bold sidebar-text">แบบประเมิน</span>
        </a>

        <a href="{{ route('users') }}" class="sidebar-nav-link flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors {{ request()->routeIs('users') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC]' }}">
            <i data-lucide="users" class="w-5 h-5 mr-3 flex-shrink-0"></i>
            <span class="font-bold sidebar-text">จัดการผู้ใช้</span>
        </a>

    </div>
    <div class="px-4 pb-6 mt-auto space-y-2">
        <button id="sidebarCollapseBtn" class="w-full flex items-center justify-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 bg-[#FFF8DC] transition-colors">
            <i id="collapse-icon" data-lucide="chevron-left" class="w-5 h-5"></i>
            <span class="font-bold sidebar-text ml-2">พับ</span>
        </button>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center justify-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 bg-[#FFF8DC] transition-colors">
            <i data-lucide="log-out" class="w-5 h-5 mr-2 flex-shrink-0"></i>
            <span class="font-bold sidebar-text">ออกจากระบบ</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</aside>

<!-- overlay for mobile when sidebar is visible -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/60 z-30 hidden lg:hidden pointer-events-none transition-opacity duration-500 ease-in-out"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const mainContent = document.getElementById('mainContent');
        const sidebarOpenBtn = document.getElementById('sidebarOpenBtn');
        const sidebarCollapseBtn = document.getElementById('sidebarCollapseBtn');
        const collapseIcon = document.getElementById('collapse-icon');
        const sidebarTexts = document.querySelectorAll('.sidebar-text');
        const sidebarNavLinks = document.querySelectorAll('.sidebar-nav-link');

        // Initialize Lucide Icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // ฟังก์ชันเปิด/ปิด sidebar (hamburger button)
        if (sidebarOpenBtn) {
            sidebarOpenBtn.addEventListener('click', function() {
                const isHidden = sidebar.classList.contains('-translate-x-full');
                
                if (isHidden) {
                    // เปิด sidebar
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.remove('hidden', 'pointer-events-none');
                    overlay.classList.add('pointer-events-auto');
                    setTimeout(() => overlay.classList.add('opacity-100'), 10);
                    
                    if (window.innerWidth >= 1024) {
                        mainContent.style.marginLeft = '16rem'; // 256px = w-64
                    }
                    localStorage.setItem('sidebarHidden', 'false');
                } else {
                    // ปิด sidebar
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.remove('opacity-100', 'pointer-events-auto');
                    overlay.classList.add('pointer-events-none');
                    setTimeout(() => overlay.classList.add('hidden'), 500);
                    
                    mainContent.style.marginLeft = '0';
                    localStorage.setItem('sidebarHidden', 'true');
                }
            });
        }

        // ฟังก์ชันพับ/ขยาย sidebar (collapse button)
        if (sidebarCollapseBtn) {
            sidebarCollapseBtn.addEventListener('click', function() {
                const isCollapsed = sidebar.classList.contains('sidebar-collapsed');
                
                if (isCollapsed) {
                    // ขยาย sidebar
                    sidebar.classList.remove('sidebar-collapsed', 'w-20');
                    sidebar.classList.add('w-64');
                    mainContent.style.marginLeft = '16rem'; // 256px
                    sidebarTexts.forEach(text => text.style.display = 'inline');
                    collapseIcon.setAttribute('data-lucide', 'chevron-left');
                    localStorage.setItem('sidebarCollapsed', 'false');
                } else {
                    // พับ sidebar
                    sidebar.classList.add('sidebar-collapsed', 'w-20');
                    sidebar.classList.remove('w-64');
                    mainContent.style.marginLeft = '5rem'; // 80px
                    sidebarTexts.forEach(text => text.style.display = 'none');
                    collapseIcon.setAttribute('data-lucide', 'chevron-right');
                    localStorage.setItem('sidebarCollapsed', 'true');
                }
                
                // Re-initialize Lucide icons after changing
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            });
        }

        // คลิก overlay เพื่อปิด sidebar (มือถือ)
        if (overlay) {
            overlay.addEventListener('click', function() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.remove('opacity-100', 'pointer-events-auto');
                overlay.classList.add('pointer-events-none');
                setTimeout(() => overlay.classList.add('hidden'), 500);
                mainContent.style.marginLeft = '0';
                localStorage.setItem('sidebarHidden', 'true');
            });
        }

        // เพิ่ม event listener ให้ทุกปุ่มนำทาง
        sidebarNavLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                // ตรวจสอบว่า sidebar ถูกย่อ (collapsed) อยู่หรือไม่
                if (sidebar.classList.contains('sidebar-collapsed')) {
                    // ขยาย sidebar ก่อนนำทาง
                    if (sidebarCollapseBtn) {
                        sidebarCollapseBtn.click();
                    }
                    
                    // หน่วงเวลาเล็กน้อยเพื่อให้ animation เสร็จก่อนนำทาง
                    e.preventDefault();
                    const href = this.getAttribute('href');
                    setTimeout(() => {
                        window.location.href = href;
                    }, 300);
                }
            });
        });

        // โหลดสถานะ sidebar จาก localStorage
        window.addEventListener('load', function() {
            const isHidden = localStorage.getItem('sidebarHidden') === 'true';
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            
            if (isHidden) {
                sidebar.classList.add('-translate-x-full');
                mainContent.style.marginLeft = '0';
            } else if (isCollapsed) {
                sidebar.classList.add('sidebar-collapsed', 'w-20');
                sidebar.classList.remove('w-64');
                mainContent.style.marginLeft = '5rem'; // 80px
                sidebarTexts.forEach(text => text.style.display = 'none');
                collapseIcon.setAttribute('data-lucide', 'chevron-right');
                
                // Re-initialize icons
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            } else {
                mainContent.style.marginLeft = '16rem'; // 256px (default)
            }
        });
    });
</script>