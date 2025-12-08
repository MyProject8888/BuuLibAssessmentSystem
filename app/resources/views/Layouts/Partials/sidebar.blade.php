<aside id="sidebar"
    class="bg-white border-r h-[calc(100vh-5rem)] fixed left-0 top-20 flex flex-col justify-between overflow-y-auto py-4 transform -translate-x-full lg:translate-x-0 transition-all duration-300 ease-in-out z-40 w-64"
    aria-label="Sidebar">

    <nav class="flex-1 px-4 space-y-3 overflow-y-auto">

        {{-- 1. Overview Button --}}
        <a href="{{ route('Home') }}"
            class="flex items-center px-4 py-3 rounded-lg border transition-all duration-300 ease-in-out lg:justify-center 
           {{ request()->routeIs('Home') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC] text-gray-700 border-gray-300 hover:bg-yellow-100' }}"
            title="ภาพรวม">
            <svg class="w-5 h-5 lg:mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>
            </svg>
            <span class="font-bold sidebar-text">ภาพรวม</span>
        </a>

        {{-- 2. Dashboard Button --}}
        <a href="{{ route('Home') }}"
            class="flex items-center px-4 py-3 rounded-lg border transition-all duration-300 ease-in-out lg:justify-center
           {{ request()->routeIs('Dashboard') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC] text-gray-700 border-gray-300 hover:bg-yellow-100' }}"
            title="แดชบอร์ด">
            <svg class="w-5 h-5 lg:mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                </path>
            </svg>
            <span class="font-bold sidebar-text">แดชบอร์ด</span>
        </a>

        {{-- 3. Assessment Forms Button --}}
        <a href="{{ route('Form.list') }}"
            class="flex items-center px-4 py-3 rounded-lg border transition-all duration-300 ease-in-out lg:justify-center
           {{ request()->routeIs('Form.*') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC] text-gray-700 border-gray-300 hover:bg-yellow-100' }}"
            title="แบบประเมิน">
            <svg class="w-5 h-5 lg:mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                </path>
            </svg>
            <span class="font-bold sidebar-text">แบบประเมิน</span>
        </a>

        {{-- 4. User Management Button --}}
        <a href="{{ route('users') }}"
            class="flex items-center px-4 py-3 rounded-lg border transition-all duration-300 ease-in-out lg:justify-center
           {{ request()->routeIs('users') ? 'bg-[#FFD700] text-black font-bold border-yellow-500' : 'bg-[#FFF8DC] text-gray-700 border-gray-300 hover:bg-yellow-100' }}"
            title="จัดการผู้ใช้">
            <svg class="w-5 h-5 lg:mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                </path>
            </svg>
            <span class="font-bold sidebar-text">จัดการผู้ใช้</span>
        </a>

    </nav>

    {{-- Logout and Collapse Button Area --}}
    <div class="px-4 pb-2 mt-auto space-y-2">
        {{-- Collapse button for desktop --}}
        <button type="button" id="sidebarCollapseBtn"
            class="flex items-center justify-center w-full px-4 py-2 rounded-lg border border-gray-300 hover:bg-yellow-100 bg-[#FFF8DC] transition-all duration-300 ease-in-out"
            title="ย่อ/ขยายแถบด้านข้าง">
            <svg id="collapse-icon" class="w-6 h-6 text-gray-700 flex-shrink-0" fill="none" stroke="currentColor"
                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12h3" />
            </svg>
            <span class="font-bold sidebar-text ml-2">ย่อแถบด้านข้าง</span>
        </button>

        {{-- Logout Button --}}
        <a href="{{ route('login') }}"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
            class="flex items-center lg:justify-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 bg-[#FFF8DC] transition-all duration-300 ease-in-out"
            title="ออกจากระบบ">
            <svg class="w-5 h-5 lg:mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                </path>
            </svg>
            <span class="font-bold sidebar-text">ออกจากระบบ</span>
        </a>
        <form id="logout-form" action="{{ route('login') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</aside>

<!-- overlay for mobile when sidebar is visible -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/60 z-30 hidden lg:hidden"></div>
