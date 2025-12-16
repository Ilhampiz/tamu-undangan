<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900">
    <div class="min-h-screen flex items-center justify-center">
        <div class="w-full sm:max-w-md px-6 py-4 bg-white shadow rounded">
            {{ $slot }}
        </div>
    </div>

    <script>
        document.documentElement.classList.remove('dark');
    </script>
</body>
</html>
