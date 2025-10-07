<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-r from-purple-100 via-pink-100 to-yellow-100 min-h-screen flex flex-col">

    {{-- Navigation --}}
    @include('layouts.navigation')

    {{-- Page Heading --}}
    @isset($header)
        <header class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white shadow-md rounded-b-2xl mb-6">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold">{{ $header }}</h1>
            </div>
        </header>
    @endisset

    {{-- Page Content --}}
   <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-gradient-to-r from-purple-200 via-pink-200 to-yellow-200 shadow-xl rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
            @yield('content')
        </div>
    </div>
</main>


    {{-- Footer --}}
    <footer class="bg-gradient-to-r from-purple-300 via-pink-300 to-yellow-300 shadow-inner mt-6 p-4 text-center text-gray-800 rounded-t-2xl">
        &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
    </footer>

</body>
</html>
