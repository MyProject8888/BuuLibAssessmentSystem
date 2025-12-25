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

<body>

    <!-- Alert Popup Container (Fixed Position - Center, Responsive) -->
    <div id="alertContainer" class="fixed top-20 sm:top-24 left-1/2 -translate-x-1/2 z-[9999] w-full max-w-[calc(100%-1rem)] sm:max-w-sm md:max-w-md space-y-3 px-2 sm:px-4">
        @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 rounded-lg shadow-lg p-4 flex items-start justify-between gap-3 animate-slide-in" role="alert" data-alert>
            <div class="flex items-start gap-3">
                <i data-lucide="check-circle" class="w-6 h-6 text-green-500 flex-shrink-0" aria-hidden="true"></i>
                <div>
                    <p class="font-semibold text-green-800">สำเร็จ!</p>
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            </div>
            <button type="button" class="text-green-500 hover:text-green-700" data-alert-close aria-label="ปิดการแจ้งเตือน">
                <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
            </button>
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 rounded-lg shadow-lg p-4 flex items-start justify-between gap-3 animate-slide-in" role="alert" data-alert>
            <div class="flex items-start gap-3">
                <i data-lucide="alert-circle" class="w-6 h-6 text-red-500 flex-shrink-0" aria-hidden="true"></i>
                <div>
                    <p class="font-semibold text-red-800">เกิดข้อผิดพลาด!</p>
                    <ul class="text-sm text-red-700 list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="text-red-500 hover:text-red-700" data-alert-close aria-label="ปิดการแจ้งเตือน">
                <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
            </button>
        </div>
        @endif
    </div>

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
