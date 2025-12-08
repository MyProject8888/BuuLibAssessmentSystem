<aside id="sidebar" class="w-64 bg-white border-r h-[calc(100vh-5rem)] fixed left-0 top-20 flex flex-col justify-between overflow-y-auto py-4 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out z-40 pointer-events-auto"
    aria-label="Sidebar">
    
    <div class="px-4 space-y-3">
        
        {{-- 1. ปุ่มภาพรวม (Overview) --}}
        <a href="{{ route('Home') }}" 
           class="flex items-center px-4 py-3 rounded-lg border transition-colors duration-300 ease-in-out 
           {{ request()->routeIs('Home') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC] text-gray-700 border-gray-300 hover:bg-yellow-100' }}">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <span class="font-bold sidebar-text">ภาพรวม</span>
        </a>

        {{-- 2. ปุ่มแดชบอร์ด (Dashboard) --}}
        {{-- หมายเหตุ: ถ้าแดชบอร์ดเป็นคนละหน้ากับ Home ให้เปลี่ยน route('Home') เป็น route('ชื่อ_route_แดชบอร์ด') นะครับ --}}
        <a href="{{ route('Home') }}" 
           class="flex items-center px-4 py-3 rounded-lg border transition-colors duration-300 ease-in-out 
           {{ request()->routeIs('Dashboard') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC] text-gray-700 border-gray-300 hover:bg-yellow-100' }}">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
            </svg>
            <span class="font-bold sidebar-text">แดชบอร์ด</span>
        </a>

        {{-- 3. ปุ่มแบบประเมิน (Assessment Forms) --}}
        {{-- เช็คทั้ง route 'Form.list' และ route ย่อยๆ ที่เกี่ยวข้อง เช่น 'Form.create', 'Form.edit' ด้วย * --}}
        <a href="{{ route('Form.list') }}" 
           class="flex items-center px-4 py-3 rounded-lg border transition-colors duration-300 ease-in-out 
           {{ request()->routeIs('Form.*') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC] text-gray-700 border-gray-300 hover:bg-yellow-100' }}">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <span class="font-bold sidebar-text">แบบประเมิน</span>
        </a>

        {{-- 4. ปุ่มจัดการผู้ใช้ (Users) --}}
        <a href="{{ route('users') }}" 
           class="flex items-center px-4 py-3 rounded-lg border transition-colors duration-300 ease-in-out 
           {{ request()->routeIs('users') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC] text-gray-700 border-gray-300 hover:bg-yellow-100' }}">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <span class="font-bold sidebar-text">จัดการผู้ใช้</span>
        </a>

    </div>

    {{-- ส่วนปุ่ม Logout (คงเดิม) --}}
    <div class="px-4 pb-6 mt-auto">
        <a href="{{ route('login') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
           class="flex items-center justify-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 bg-[#FFF8DC] transition-colors duration-300 ease-in-out">
            <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            <span class="font-bold sidebar-text">ออกจากระบบ</span>
        </a>
        <form id="logout-form" action="{{ route('login') }}" style="display: none;">
            @csrf
        </form>
    </div>
</aside>

<!-- overlay for mobile when sidebar is visible (use opacity/visibility to animate) -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/40 z-30 opacity-0 invisible pointer-events-none lg:hidden transition-opacity duration-500 ease-in-out"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const hamburger = document.getElementById('sidebarOpenBtn');
        const overlay = document.getElementById('sidebar-overlay');

        function toggleSidebar(show) {
            if (show) {
                // === เปิด Sidebar ===
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');

                // ดันเนื้อหาหลักด้วย Margin (CSS transition จะทำให้มันค่อยๆ ไหลไปเอง)
                mainContent.classList.remove('ml-0');
                mainContent.classList.add('lg:ml-64'); 

                // *** ลบโค้ดส่วน contentWrapper ออก เพื่อแก้การกระตุก ***

                // จัดการ Overlay บนมือถือ
                if (window.innerWidth < 1024) {
                    overlay.classList.remove('opacity-0', 'invisible', 'pointer-events-none');
                    overlay.classList.add('opacity-100', 'visible', 'pointer-events-auto');
                }
                localStorage.setItem('sidebarHidden', 'false');

            } else {
                // === ปิด Sidebar ===
                sidebar.classList.remove('translate-x-0');
                sidebar.classList.add('-translate-x-full');

                // ดึงเนื้อหาหลักกลับมาเต็มจอ (ไหลกลับมาเอง)
                mainContent.classList.remove('lg:ml-64');
                mainContent.classList.add('ml-0');

                // *** ลบโค้ดส่วน contentWrapper ออก ***

                overlay.classList.remove('opacity-100', 'visible', 'pointer-events-auto');
                overlay.classList.add('opacity-0', 'invisible', 'pointer-events-none');
                localStorage.setItem('sidebarHidden', 'true');
            }
        }

        if (hamburger) {
            hamburger.addEventListener('click', function(e) {
                e.preventDefault();
                const isHidden = sidebar.classList.contains('-translate-x-full');
                toggleSidebar(isHidden);
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function() { toggleSidebar(false); });
        }

        // Init State
        const isHidden = localStorage.getItem('sidebarHidden') === 'true';
        if (isHidden) {
            toggleSidebar(false);
        } else {
            if(window.innerWidth >= 1024) toggleSidebar(true);
            else toggleSidebar(false);
        }
    });
</script>