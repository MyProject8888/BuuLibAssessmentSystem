<aside class="w-64 bg-white border-r h-[calc(100vh-5rem)] fixed left-0 top-20 flex flex-col justify-between overflow-y-auto py-4"
    aria-label="Sidebar">
    <div class="px-4 space-y-3">
        <a href="{{ route('Home') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 bg-[#FFF8DC] transition-colors">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <span class="font-bold">ภาพรวม</span>
        </a>
        <a href="{{ route('Home') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 bg-[#FFF8DC] transition-colors">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                </path>
            </svg>
            <span class="font-bold">แดชบอร์ด</span>
        </a>
        <a href="{{ route('Form.create') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 bg-[#FFF8DC] transition-colors">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                </path>
            </svg>
            <span class="font-bold">แบบประเมิน</span>
        </a>
        <a href="{{ route('users') }}" class="flex items-center px-4 py-3 text-black rounded-lg border border-yellow-500 bg-[#FFD700] shadow-sm transition-colors">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                </path>
            </svg>
            <span class="font-bold">จัดการผู้ใช้</span>
        </a>
    </div>
    <div class="px-4 pb-6 mt-auto">
        <a href="{{ route('login') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center justify-center px-4 py-3 text-gray-700 rounded-lg border border-gray-300 hover:bg-yellow-100 bg-[#FFF8DC] transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                </path>
            </svg>
            <span class="font-bold">ออกจากระบบ</span>
        </a>
        <form id="logout-form" action="{{ route('login') }}" style="display: none;">
            @csrf
        </form>
    </div>
</aside>