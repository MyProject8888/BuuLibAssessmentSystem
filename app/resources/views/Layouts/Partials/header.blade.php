<header class="bg-[#FFD700] px-6 py-3 flex justify-between items-center shadow-md fixed top-0 w-full z-50 h-20">
    <div class="flex items-center gap-4">
        <!-- Logo Area -->
        <div class="-ml-4 bg-white p-1 rounded-2xl flex items-center gap-2 px-2">
            <!-- Placeholder for Logo -->
            <!--<img src="/home/coop/65160165/project-laravel-test/app/public/asset/images/buu-logo.png" alt="BUU Logo" class="h-10 w-10 rounded-full" object-contain>-->
            <img src="{{ asset('asset/images/RMlogo_buu_library2.png') }}" alt="BUU Logo" class="h-16 w-auto object-contain">
        </div>
        <h1 class="text-3xl font-bold text-black hidden md:block" style="margin-left: 20px;">ระบบบริหารการจัดการ แบบประเมิน</h1>
    </div>

    <div class="text-right text-sm font-medium text-black">
        @auth
            <div>
                ชื่อ:
                {{
                    auth()->user()->User_name
                    ?? auth()->user()->Username
                    ?? auth()->user()->username
                    ?? auth()->user()->name
                    ?? auth()->user()->email
                    ?? 'ไม่ระบุ'
                }}
            </div>
            <div>
                สิทธิ์:
                {{
                    optional(optional(auth()->user())->role)->Role_name
                    ?? auth()->user()->Type
                    ?? auth()->user()->role_name
                    ?? 'ไม่ระบุ'
                }}
            </div>
        @else
            <a href="{{ route('login') }}" class="inline-block px-3 py-1 bg-white text-black rounded">เข้าสู่ระบบ</a>
        @endauth
    </div>
</header>