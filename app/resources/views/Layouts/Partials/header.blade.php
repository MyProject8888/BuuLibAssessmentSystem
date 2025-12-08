<header class="bg-[#FFD700] px-6 py-3 flex justify-between items-center shadow-md fixed top-0 w-full z-50 h-20">
    <div class="flex items-center gap-4">
        <!-- Hamburger button to open/close sidebar -->
        <button id="sidebarOpenBtn" aria-label="Open sidebar" class="p-2 rounded-md hover:bg-white/20 -ml-2">
            <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
        <!-- Logo Area -->
        <div class="-ml-2 bg-white p-1 rounded-2xl flex items-center gap-2 px-2">
            <!-- Placeholder for Logo -->
            <!--<img src="/home/coop/65160165/project-laravel-test/app/public/asset/images/buu-logo.png" alt="BUU Logo" class="h-10 w-10 rounded-full" object-contain>-->
            <img src="{{ asset('asset/images/RMlogo_buu_library2.png') }}" alt="BUU Logo" class="h-16 w-auto object-contain">
        </div>
        <h1 class="text-3xl font-bold text-black hidden md:block" style="margin-left: 20px;">ระบบบริหารการจัดการ แบบประเมิน</h1>
    </div>
    <div class="text-right text-sm font-medium text-black">
        <div>ชื่อ: John Cena</div>
        <div>สิทธิ์: Super Admin</div>
    </div>
</header>