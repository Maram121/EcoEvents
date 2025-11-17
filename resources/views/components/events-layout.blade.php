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

        <!-- Styles -->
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
                        },
                        animation: {
                            'float': 'float 6s ease-in-out infinite',
                            'glow': 'glow 2s ease-in-out infinite alternate',
                            'slide-up': 'slideUp 0.8s ease-out',
                            'fade-in': 'fadeIn 1s ease-out',
                            'scale-in': 'scaleIn 0.6s ease-out',
                            'pulse-glow': 'pulseGlow 3s ease-in-out infinite',
                            'bounce-gentle': 'bounceGentle 2s ease-in-out infinite',
                            'slide-in-left': 'slideInLeft 0.8s ease-out',
                            'slide-in-right': 'slideInRight 0.8s ease-out',
                        }
                    }
                }
            }
        </script>

        <!-- Scripts -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
                        },
                        animation: {
                            'float': 'float 6s ease-in-out infinite',
                            'glow': 'glow 2s ease-in-out infinite alternate',
                            'slide-up': 'slideUp 0.8s ease-out',
                            'fade-in': 'fadeIn 1s ease-out',
                            'scale-in': 'scaleIn 0.6s ease-out',
                            'pulse-glow': 'pulseGlow 3s ease-in-out infinite',
                            'bounce-gentle': 'bounceGentle 2s ease-in-out infinite',
                            'slide-in-left': 'slideInLeft 0.8s ease-out',
                            'slide-in-right': 'slideInRight 0.8s ease-out',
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

            /* Animations */
            @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
            @keyframes glow { from { box-shadow: 0 0 20px rgba(124, 179, 66, 0.3); } to { box-shadow: 0 0 30px rgba(124, 179, 66, 0.6), 0 0 40px rgba(0, 188, 212, 0.3); } }
            @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
            @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
            @keyframes scaleIn { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
            @keyframes pulseGlow { 
                0%, 100% { box-shadow: 0 0 20px rgba(124, 179, 66, 0.4), 0 0 40px rgba(0, 188, 212, 0.2); transform: scale(1); }
                50% { box-shadow: 0 0 30px rgba(124, 179, 66, 0.6), 0 0 60px rgba(0, 188, 212, 0.4); transform: scale(1.05); }
            }
            @keyframes bounceGentle {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-10px); }
            }
            @keyframes slideInLeft {
                from { transform: translateX(-50px); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideInRight {
                from { transform: translateX(50px); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }

            .floating-orb {
                position: absolute;
                border-radius: 50%;
                background: radial-gradient(circle at 30% 30%, rgba(124, 179, 66, 0.4), rgba(0, 188, 212, 0.2));
                filter: blur(10px);
                z-index: -1;
                animation: float 8s ease-in-out infinite;
            }
        </style>
    </head>
    <body class="font-sans antialiased relative overflow-x-hidden">
        <!-- Floating Orbs optionnels -->
        @if(isset($showFloatingOrbs) && $showFloatingOrbs)
            <div class="floating-orb w-64 h-64 -top-32 -left-32 opacity-30" style="animation-delay: 0s;"></div>
            <div class="floating-orb w-48 h-48 top-1/4 -right-24 opacity-20" style="animation-delay: 2s;"></div>
            <div class="floating-orb w-32 h-32 bottom-1/4 left-1/4 opacity-25" style="animation-delay: 4s;"></div>
        @endif

        <!-- Navigation -->
        <x-navbar />

        <!-- Contenu principal -->
        <main class="min-h-screen pt-24"> <!-- Ajout de pt-24 pour l'espace en haut -->
            {{ $slot }}
        </main>

        <!-- Footer -->
        <x-footer />

        <!-- Scripts pour animations -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Animation au défilement
                const observerOptions = {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                };
                
                const observer = new IntersectionObserver(function(entries) {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.style.animationPlayState = 'running';
                            observer.unobserve(entry.target);
                        }
                    });
                }, observerOptions);
                
                // Observer les éléments avec des animations
                document.querySelectorAll('.animate-slide-up, .animate-fade-in, .animate-scale-in, .animate-slide-in-left, .animate-slide-in-right').forEach(el => {
                    el.style.animationPlayState = 'paused';
                    observer.observe(el);
                });
            });
        </script>
    </body>
</html>

<!-- Dans resources/views/layout.blade.php -->
<style>
    /* Ajoutez ces animations dans le layout */
    @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
    @keyframes glow { from { box-shadow: 0 0 20px rgba(124, 179, 66, 0.3); } to { box-shadow: 0 0 30px rgba(124, 179, 66, 0.6), 0 0 40px rgba(0, 188, 212, 0.3); } }
    @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes scaleIn { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    @keyframes pulseGlow { 
        0%, 100% { box-shadow: 0 0 20px rgba(124, 179, 66, 0.4), 0 0 40px rgba(0, 188, 212, 0.2); transform: scale(1); }
        50% { box-shadow: 0 0 30px rgba(124, 179, 66, 0.6), 0 0 60px rgba(0, 188, 212, 0.4); transform: scale(1.05); }
    }
    @keyframes bounceGentle {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    @keyframes slideInLeft {
        from { transform: translateX(-50px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideInRight {
        from { transform: translateX(50px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    .floating-orb {
        position: absolute;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, rgba(124, 179, 66, 0.4), rgba(0, 188, 212, 0.2));
        filter: blur(10px);
        z-index: -1;
        animation: float 8s ease-in-out infinite;
    }

    .event-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    /* Style spécifique pour les pages de profil */
    .profile-container {
        padding-top: 2rem;
        padding-bottom: 2rem;
    }

    @media (min-width: 768px) {
        .profile-container {
            padding-top: 3rem;
            padding-bottom: 3rem;
        }
    }
</style>