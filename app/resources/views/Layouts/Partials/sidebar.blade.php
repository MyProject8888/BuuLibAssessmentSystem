<aside id="sidebar" class="w-64 bg-white border-r h-[calc(100vh-5rem)] fixed left-0 top-20 flex flex-col justify-between overflow-y-auto py-4 transition-all duration-500 ease-in-out z-40 pointer-events-auto"
    aria-label="Sidebar">
    <div class="px-4 space-y-3">

        <a href="{{ route('overview') }}" class="sidebar-nav-link flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors {{ request()->routeIs('overview') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC]' }}">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <span class="font-bold sidebar-text">ภาพรวม</span>
        </a>

        <a href="{{ route('dashboard') }}" class="sidebar-nav-link flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC]' }}">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
            </svg>
            <span class="font-bold sidebar-text">แดชบอร์ด</span>
        </a>

        <a href="{{ route('Form.list') }}" class="sidebar-nav-link flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors {{ request()->routeIs('Form.list') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC]' }}">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <span class="font-bold sidebar-text">แบบประเมิน</span>
        </a>

        <a href="{{ route('users') }}" class="sidebar-nav-link flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 transition-colors {{ request()->routeIs('users') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC]' }}">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <span class="font-bold sidebar-text">จัดการผู้ใช้</span>
        </a>

    </div>
    <div class="px-4 pb-6 mt-auto space-y-2">
        <button id="sidebarCollapseBtn" class="w-full flex items-center justify-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 bg-[#FFF8DC] transition-colors">
            <svg id="collapse-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12h3" />
            </svg>
            <span class="font-bold sidebar-text ml-2">พับ</span>
        </button>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center justify-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 bg-[#FFF8DC] transition-colors">
            <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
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
        const sidebarNavLinks = document.querySelectorAll('.sidebar-nav-link');
        const sidebar = document.getElementById('sidebar');

        // เพิ่ม event listener ให้ทุกปุ่มนำทาง
        sidebarNavLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                // ตรวจสอบว่า sidebar ถูกย่อ (collapsed) อยู่หรือไม่
                if (sidebar.classList.contains('sidebar-collapsed')) {
                    // ขยาย sidebar ก่อนนำทาง
                    const collapseBtn = document.getElementById('sidebarCollapseBtn');
                    if (collapseBtn) {
                        collapseBtn.click(); // เรียกใช้ฟังก์ชันขยาย sidebar
                    }

                    // หน่วงเวลาเล็กน้อยเพื่อให้ animation เสร็จก่อนนำทาง
                    e.preventDefault();
                    const href = this.getAttribute('href');
                    setTimeout(() => {
                        window.location.href = href;
                    }, 300); // รอ 300ms ให้ sidebar ขยายเสร็จ
                }
                // ถ้า sidebar ไม่ถูกย่อ ให้นำทางตามปกติ
            });
        });
    });
</script>