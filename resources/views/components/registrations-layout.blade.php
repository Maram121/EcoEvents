<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EcoEvents') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            'logo-green': '#7CB342',
                            'logo-teal': '#00BCD4',
                            'logo-dark-teal': '#0097A7',
                            'logo-forest': '#2E7D32',
                            'logo-lime': '#4CAF50',
                            'glass-green': 'rgba(124, 179, 66, 0.1)',
                            'glass-teal': 'rgba(0, 188, 212, 0.1)',
                        }
                    }
                }
            }
        </script>
        <style>
            body {
                background: linear-gradient(135deg, #f1f8e9 0%, #e8f5e8 50%, #e0f2f1 100%);
                min-height: 100vh;
            }

            .glass-card {
                background: rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.25);
            }

            .glass-effect {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <!-- Navigation personnalisée pour Events -->
        <nav class="glass-effect sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('home') }}" class="flex items-center group">
                            <div class="h-10 w-10 rounded-full bg-gradient-to-r from-logo-green to-logo-teal flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17,8C8,10 5.9,16.17 3.82,21.34L5.71,22L6.66,19.7C7.14,19.87 7.64,20 8,20C19,20 22,3 22,3C21,5 14,5.25 9,6.25C4,7.25 2,11.5 2,13.5C2,15.5 3.75,17.25 3.75,17.25C7,8 17,8 17,8Z"/>
                                </svg>
                            </div>
                            <span class="ml-2 text-xl font-bold bg-gradient-to-r from-logo-forest to-logo-teal bg-clip-text text-transparent">EcoEvents</span>
                        </a>
                    </div>

                    <div class="flex items-center space-x-4">
                        <a href="{{ route('home') }}" class="text-logo-forest hover:text-logo-green transition-colors">Accueil</a>
                      @if(auth()->user()->isOrganizer() || auth()->user()->isAdmin())
        <!-- Show for organizers and admins -->
        <a href="{{ route('registrations.index') }}" class="text-logo-forest hover:text-logo-teal transition-colors">Gestion inscriptions</a>
        <a href="{{ route('attendances.index') }}" class="text-logo-forest hover:text-logo-teal transition-colors">Gestion présences</a>
    @else
        <!-- Show for participants -->
        <a href="{{ route('registrations.my-registrations') }}" class="text-logo-forest hover:text-logo-teal transition-colors">Mes inscriptions</a>
        <a href="{{ route('my-attendance') }}" class="text-logo-forest hover:text-logo-teal transition-colors">Mes présences</a>
    @endif

                        
                        <!-- Menu utilisateur -->
                        <div class="relative">
                            <button class="flex items-center space-x-2 text-logo-forest hover:text-logo-green transition-colors">
                                <div class="h-8 w-8 rounded-full bg-gradient-to-r from-logo-teal to-logo-dark-teal flex items-center justify-center text-white text-sm font-medium">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span>{{ Auth::user()->name }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Contenu principal -->
        <main>
            {{ $slot }}
        </main>
    </body>
</html>