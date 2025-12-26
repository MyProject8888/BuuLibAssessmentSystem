<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- <title>ระบบบริหารการจัดการแบบประเมิน</title> -->
    <title>@yield('title')</title>
    @stack('css')
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/Layout.css') }}?v={{ time() }}">
    <!-- jQuery should load before Vite -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .animate-slide-in {
            animation: slideIn 0.3s ease-out forwards;
        }

    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="@if(session('success') || $errors->any()) alert-active @endif">

    <style>
        /* When alert is active, hide fixed elements behind overlay */
        .alert-active header,
        .alert-active #sidebar,
        .alert-active #sidebarOverlay {
            z-index: 1 !important;
        }
    </style>

    <!-- Alert Popup with Backdrop (Center of Screen) -->
    @if(session('success') || $errors->any())
    <div id="alertBackdrop" class="fixed inset-0 z-[9999]" style="background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);" onclick="closeAlert()"></div>
    <div id="alertContainer" class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-[99999] w-full max-w-sm sm:max-w-md px-4">
        @if(session('success'))
        <div class="bg-white rounded-xl p-6 flex flex-col items-center gap-4 animate-slide-in" role="alert" data-alert style="box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                <i data-lucide="check-circle" class="w-10 h-10 text-green-500" aria-hidden="true"></i>
            </div>
            <div class="text-center">
                <p class="text-xl font-bold text-green-800 mb-2">สำเร็จ!</p>
                <p class="text-base text-gray-600">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="closeAlert()" class="mt-2 px-6 py-2 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg transition-colors" data-alert-close>
                ตกลง
            </button>
        </div>
        @endif

        @if($errors->any())
        <div class="bg-white rounded-xl p-6 flex flex-col items-center gap-4 animate-slide-in" role="alert" data-alert style="box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-10 h-10 text-red-500" aria-hidden="true"></i>
            </div>
            <div class="text-center">
                <p class="text-xl font-bold text-red-800 mb-2">เกิดข้อผิดพลาด!</p>
                <ul class="text-base text-gray-600 list-disc list-inside space-y-1 text-left">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" onclick="closeAlert()" class="mt-2 px-6 py-2 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-lg transition-colors" data-alert-close>
                ตกลง
            </button>
        </div>
        @endif
    </div>
    <script>
        function closeAlert() {
            const backdrop = document.getElementById('alertBackdrop');
            const container = document.getElementById('alertContainer');
            if (backdrop) backdrop.remove();
            if (container) container.remove();
            document.body.classList.remove('alert-active');
        }
        // Auto close after 5 seconds
        setTimeout(closeAlert, 5000);
    </script>
    @endif

    @include('Layouts.Partials.header')

    <div class="flex pt-16 sm:pt-20 h-screen">

        @include('Layouts.Partials.sidebar')

        <main id="main-content" class="content flex-1 lg:ml-64 p-2 sm:p-4 md:p-6 transition-all duration-300 ease-in-out">
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/alert.js') }}?v={{ time() }}"></script>
    @stack('scripts')

    <!-- Lucide icons: replace inline SVGs with data attributes -->
    <script src="https://unpkg.com/lucide/dist/lucide.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide && typeof lucide.replace === 'function') {
                lucide.replace({ 'stroke-width': 1.5 });
            }
        });
    </script>

</body>

</html>
