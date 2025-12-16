<!DOCTYPE html>
<html lang="th">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <title>ระบบบริหารการจัดการแบบประเมิน</title> -->
    @stack('css')
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/Layout.css') }}?v={{ time() }}">
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
</head>

<body>

    @include('Layouts.Partials.header')

    <div class="flex pt-20">

        @include('Layouts.Partials.sidebar')

        <main id="main-content" class="content flex-1 lg:ml-64 p-6 min-h-screen transition-all duration-300 ease-in-out">
            @yield('content')
        </main>
    </div>

    @stack('scripts')

</body>

</html>