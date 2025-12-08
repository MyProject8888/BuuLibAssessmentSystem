<!DOCTYPE html>
<html lang="th">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบบริหารการจัดการแบบประเมิน</title>
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
    @stack('css')
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/Layout.css') }}?v={{ time() }}">

</head>

<body class="page">

    <!-- Include Header -->
    @include('Layouts.Partials.header')

    <div class="flex pt-20"> <!-- pt-20 เพื่อเว้นที่ให้ Header -->

        <!-- Include Sidebar -->
        @include('Layouts.Partials.sidebar')

        <!-- Main Content -->
        <main id="main-content" class="content flex-1 ml-0 lg:ml-64 p-6 min-h-screen transition-all duration-300 ease-in-out">

            <div id="content-wrapper" class="w-full mx-auto">
                @yield('content')
            </div>

        </main>
    </div>

    <!-- Sidebar visibility controlled by header hamburger + sidebar partial script -->
    @stack('scripts')
</body>

</html>