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

        <!-- Styles -->
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Scripts -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="font-sans antialiased relative overflow-x-hidden">
        <!-- Updated floating orbs with logo-inspired colors -->
        <div class="floating-orb w-64 h-64 -top-32 -left-32 opacity-30" style="animation-delay: 0s; background: linear-gradient(45deg, rgba(124, 179, 66, 0.25), rgba(76, 175, 80, 0.15));"></div>
        <div class="floating-orb w-48 h-48 top-1/4 -right-24 opacity-20" style="animation-delay: 2s; background: linear-gradient(45deg, rgba(0, 188, 212, 0.25), rgba(0, 151, 167, 0.15));"></div>
        <div class="floating-orb w-32 h-32 bottom-1/4 left-1/4 opacity-25" style="animation-delay: 4s; background: linear-gradient(45deg, rgba(46, 125, 50, 0.25), rgba(124, 179, 66, 0.15));"></div>

        <div class="relative z-10 min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
<main>
    @yield('content')
</main>

        </div>
    </body>
</html>
