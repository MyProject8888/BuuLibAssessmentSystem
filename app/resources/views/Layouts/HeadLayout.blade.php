<!DOCTYPE html>
<html lang="th">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <title>แบบประเมิน</title> -->
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
    @stack('css')

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('asset/images/buu-logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('asset/images/buu-logo.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/Layout.css') }}?v={{ time() }}">
    <style>
        html {
            scroll-padding-top: 6rem; /* รองรับ Sticky Header 5rem + buffer */
        }
    </style>
</head>

<body>

    <!-- Header -->
    @include('Layouts.Partials.header')



    <!-- Main Content -->
    <div class="pt-20">
        <!-- rm class content -->
        @yield('content')
    </div>

    <script>

    </script>
    @stack('scripts')
</body>

</html>
