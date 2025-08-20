<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="bg-indigo-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-users text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold">Sistem Arisan</h1>
            <p class="text-gray-600 mt-1">Kelola arisan dengan mudah</p>
        </div>
        
        <!-- Konten -->
        <div class="bg-white rounded-xl shadow-md p-8">
            @yield('content') <!-- PERUBAHAN DI SINI -->
        </div>
        
        <!-- Footer -->
        <div class="text-center text-gray-500 text-sm mt-6">
            &copy; {{ date('Y') }} Sistem Arisan. All rights reserved.
        </div>
    </div>
</body>
</html>