<!DOCTYPE html>
<html lang="th">

<head>
    <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบประเมิน</title>
    <script src="https://cdn.tailwindcss.com"></script>
     @stack('css')
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 flex flex-col h-screen overflow-hidden">

    <!-- Header -->
    @include('Layouts.Partials.header')



    <!-- Main Content -->
    <div id="main-content" class="flex-1 overflow-y-auto bg-gray-100 relative">
        <div class="pt-16 transition-all duration-300">
            @yield('content')
        </div>
    </div>

    <script>

    </script>
    @stack('scripts')
</body>

</html>