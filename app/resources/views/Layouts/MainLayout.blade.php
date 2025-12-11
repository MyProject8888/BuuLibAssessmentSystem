<!DOCTYPE html>
<html lang="th">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบบริหารการจัดการแบบประเมิน</title>
    @stack('css')
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="{{ asset('css/Layout.css') }}?v={{ time() }}">
</head>

<body class="page bg-gray-50">

    <!-- Include Header -->
    @include('Layouts.Partials.header')

    <div class="flex pt-24">
        
        <!-- Include Sidebar -->
        @include('Layouts.Partials.sidebar')

        <!-- Main Content -->
        <main id="mainContent" class="flex-1 p-6 min-h-screen transition-all duration-500 ease-in-out" style="margin-left: 16rem;">
            @yield('content')
        </main>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();
    </script>


</body>

</html>