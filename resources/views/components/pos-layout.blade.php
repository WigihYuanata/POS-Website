<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'POS System') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        body { margin: 0; padding: 0; background-color: #F3F4F6; } /* gray-100 */
    </style>
</head>
<body class="font-sans antialiased text-gray-900">

    <div x-data="posApp()" class="h-screen w-full flex overflow-hidden bg-gray-50">
        
        <main class="flex-1 flex flex-col min-w-0 bg-gray-50 h-full relative">
            
            {{ $slot }}
        </main>

        <!-- Injected from index.blade.php -->
        @yield('cart')

    </div>
</body>
</html>
