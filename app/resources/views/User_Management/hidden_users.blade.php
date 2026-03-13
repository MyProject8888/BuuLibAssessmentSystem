{{--
|--------------------------------------------------------------------------
| Hidden Users Page (หน้าแสดงผู้ใช้ที่ถูกซ่อน)
|--------------------------------------------------------------------------
|
| หน้านี้แสดงรายชื่อผู้ใช้ที่ถูกซ่อน (soft-hidden) ออกจากระบบ
| - สามารถค้นหาผู้ใช้ด้วยชื่อหรืออีเมล
| - สามารถกู้คืน (restore) ผู้ใช้กลับเข้าระบบได้
|
| ตัวแปรที่ต้องส่งมาจาก Controller:
|   - $users (LengthAwarePaginator) : รายการผู้ใช้ที่ถูกซ่อน (paginated)
|
| Partial ที่ใช้:
|   - User_Management.partials.hidden-users-table : ตารางแสดงข้อมูลผู้ใช้
|
| Routes ที่เกี่ยวข้อง:
|   - users           : หน้าจัดการผู้ใช้หลัก
|   - users.hidden    : หน้านี้ (แสดงผู้ใช้ที่ถูกซ่อน)
|   - users.restore   : POST endpoint สำหรับกู้คืนผู้ใช้
|
--}}

@extends('Layouts.MainLayout')

@section('content')

    {{-- โหลด CSS ตัวแปรสีกลาง (root.css) --}}
    <link rel="stylesheet" href="{{ asset('css/root.css') }}">

    {{-- ============================================================== --}}
    {{-- Page Container                                                  --}}
    {{-- ============================================================== --}}
    <div class="mx-4 sm:mx-6 md:mx-8 my-1 flex flex-col gap-1 p-1">

        {{-- ========================================================== --}}
        {{-- Header Section: ปุ่มกลับ + ช่องค้นหา + สรุปจำนวนผู้ใช้      --}}
        {{-- ========================================================== --}}
        <div class="p-4">
            <div class="rounded-lg shadow-md p-4 flex flex-col md:flex-row items-center gap-4"
                style="background-color: var(--color-third); border-radius: 0.5rem;">

                {{-- ปุ่มกลับไปหน้าจัดการผู้ใช้หลัก --}}
                <a href="{{ route('users') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white hover:bg-gray-100 text-gray-700 rounded-lg font-medium transition-colors shadow-sm border border-gray-300">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    กลับไปหน้าจัดการผู้ใช้
                </a>

                {{-- ฟอร์มค้นหาผู้ใช้ (ค้นหาด้วยชื่อหรืออีเมล, ส่ง GET กลับหน้าเดิม) --}}
                <form action="{{ route('users.hidden') }}" method="GET" class="flex-1 w-full md:w-auto">
                    <div class="relative">
                        <i data-lucide="search"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="w-full h-12 pl-11 pr-4 rounded-full text-sm bg-white placeholder-gray-400 focus:outline-none"
                            placeholder="ค้นหาชื่อหรืออีเมล">
                    </div>
                </form>

                {{-- หัวข้อ + Badge แสดงจำนวนผู้ใช้ที่ถูกซ่อนทั้งหมด --}}
                <div class="flex items-center gap-2 text-gray-700">
                    <i data-lucide="eye-off" class="w-5 h-5"></i>
                    <span class="font-semibold">ผู้ใช้ที่ถูกซ่อน</span>
                    <span class="bg-gray-500 text-white text-xs px-2 py-1 rounded-full">
                        {{ $users->total() }}
                    </span>
                </div>
            </div>
        </div>

        {{-- ========================================================== --}}
        {{-- Table Section: ตารางแสดงรายชื่อผู้ใช้ที่ถูกซ่อน              --}}
        {{-- โหลดจาก partial: hidden-users-table                        --}}
        {{-- ========================================================== --}}
        <div class="p-3 sm:p-4 flex-1 flex flex-col">
            <div id="hiddenUsersTableSection">
                @include('User_Management.partials.hidden-users-table')
            </div>
        </div>

    </div>

    {{-- ============================================================== --}}
    {{-- JavaScript: ตั้งค่า Routes & CSRF Token สำหรับ AJAX              --}}
    {{-- ============================================================== --}}
    <script>
        // ---------- Global Config ----------
        // CSRF Token สำหรับส่ง AJAX request (ป้องกัน CSRF attack)
        window.csrfToken = "{{ csrf_token() }}";

        // Route URLs ที่ใช้ใน JavaScript (:id จะถูกแทนที่ด้วย userId จริงตอนเรียกใช้)
        window.userRoutes = {
            restore: "{{ route('users.restore', ':id') }}",
            hidden: "{{ route('users.hidden') }}"
        };

        // ---------- Restore User ----------
        /**
         * กู้คืนผู้ใช้ที่ถูกซ่อน
         *
         * ขั้นตอนการทำงาน:
         * 1. แสดง confirm dialog ให้ยืนยัน
         * 2. ส่ง POST request ไปยัง users.restore route
         * 3. แสดง alert แจ้งผลลัพธ์ (สำเร็จ/ผิดพลาด)
         * 4. ถ้าสำเร็จ → reload หน้าหลัง 1.5 วินาที
         *
         * @param {number|string} userId   - ID ของผู้ใช้ที่ต้องการกู้คืน
         * @param {string}        userName - ชื่อผู้ใช้ (แสดงใน confirm dialog)
         */
        async function restoreUser(userId, userName) {
            if (!confirm(`ต้องการกู้คืนผู้ใช้ "${userName}" หรือไม่?`)) {
                return;
            }

            try {
                // สร้าง URL โดยแทนที่ :id ด้วย userId จริง
                const restoreUrl = window.userRoutes.restore.replace(':id', userId);

                // ส่ง POST request แบบ AJAX
                const response = await fetch(restoreUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': window.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    showRestoreAlert(data.message || 'กู้คืนผู้ใช้สำเร็จ', 'success');

                    // รอ 1.5 วินาทีแล้ว reload เพื่อให้ผู้ใช้เห็น alert ก่อน
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showRestoreAlert(data.message || 'เกิดข้อผิดพลาด', 'error');
                }
            } catch (error) {
                console.error('Error restoring user:', error);
                showRestoreAlert('เกิดข้อผิดพลาดในการกู้คืนผู้ใช้', 'error');
            }
        }

        // ---------- Alert Popup ----------
        /**
         * แสดง Alert Popup กลางจอ (พร้อม backdrop เบลอพื้นหลัง)
         *
         * รองรับ 2 ประเภท:
         *   - 'success' : สีเขียว พร้อมไอคอน check-circle
         *   - 'error'   : สีแดง พร้อมไอคอน alert-circle
         *
         * @param {string} message - ข้อความที่ต้องการแสดง
         * @param {string} type    - ประเภท alert ('success' | 'error')
         */
        function showRestoreAlert(message, type = 'info') {
            // ลบ alert เก่าออกก่อน (ป้องกันซ้อนกัน)
            const oldBackdrop = document.getElementById('jsAlertBackdrop');
            const oldContainer = document.getElementById('jsAlertContainer');
            if (oldBackdrop) oldBackdrop.remove();
            if (oldContainer) oldContainer.remove();

            // กำหนดสี/ไอคอนตามประเภท alert
            const config = {
                success: {
                    title: 'สำเร็จ!',
                    iconBg: '#dcfce7',
                    iconColor: '#22c55e',
                    titleColor: '#166534',
                    buttonBg: '#22c55e',
                    buttonHoverBg: '#16a34a',
                    icon: 'check-circle'
                },
                error: {
                    title: 'เกิดข้อผิดพลาด!',
                    iconBg: '#fee2e2',
                    iconColor: '#ef4444',
                    titleColor: '#991b1b',
                    buttonBg: '#ef4444',
                    buttonHoverBg: '#dc2626',
                    icon: 'alert-circle'
                }
            };

            const c = config[type] || config.success;

            // สร้าง Backdrop (พื้นหลังเบลอ, คลิกเพื่อปิด)
            const backdrop = document.createElement('div');
            backdrop.id = 'jsAlertBackdrop';
            backdrop.className = 'fixed inset-0 z-[9999]';
            backdrop.style.cssText = 'background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(8px);';
            backdrop.onclick = closeRestoreAlert;

            // สร้าง Alert Container (กล่อง popup กลางจอ)
            const container = document.createElement('div');
            container.id = 'jsAlertContainer';
            container.className =
                'fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-[99999] w-full max-w-sm sm:max-w-md px-4';

            container.innerHTML = `
                <div class="bg-white rounded-xl p-6 flex flex-col items-center gap-4"
                     role="alert"
                     style="box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);">

                    {{-- ไอคอนวงกลม --}}
                    <div class="w-16 h-16 rounded-full flex items-center justify-center"
                         style="background-color: ${c.iconBg};">
                        <i data-lucide="${c.icon}" class="w-10 h-10"
                           style="color: ${c.iconColor};"></i>
                    </div>

                    {{-- ข้อความ --}}
                    <div class="text-center">
                        <p class="text-xl font-bold mb-2" style="color: ${c.titleColor};">${c.title}</p>
                        <p class="text-base" style="color: #4b5563;">${message}</p>
                    </div>

                    {{-- ปุ่มตกลง --}}
                    <button type="button" onclick="closeRestoreAlert()"
                            class="mt-2 px-6 py-2 text-white font-semibold rounded-lg transition-colors"
                            style="background-color: ${c.buttonBg};">
                        ตกลง
                    </button>
                </div>
            `;

            // แทรก element เข้า DOM
            document.body.appendChild(backdrop);
            document.body.appendChild(container);

            // render Lucide icons ใน popup ที่เพิ่งสร้าง
            if (typeof window.recreateLucide === 'function') window.recreateLucide();
        }

        /**
         * ปิด Alert Popup (ลบ backdrop + container ออกจาก DOM)
         */
        function closeRestoreAlert() {
            const backdrop = document.getElementById('jsAlertBackdrop');
            const container = document.getElementById('jsAlertContainer');
            if (backdrop) backdrop.remove();
            if (container) container.remove();
        }
    </script>

    {{-- ============================================================== --}}
    {{-- Initialize: render Lucide icons เมื่อ DOM พร้อม                  --}}
    {{-- ============================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof window.recreateLucide === 'function') window.recreateLucide();
        });
    </script>

@endsection
