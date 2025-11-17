<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Articles' }} - EcoEvents</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @yield('head')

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
                        'glass-forest': 'rgba(46, 125, 50, 0.1)',
                    },
                    backdropBlur: {
                        'xs': '2px',
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'slide-up': 'slideUp 0.8s ease-out',
                        'fade-in': 'fadeIn 1s ease-out',
                        'scale-in': 'scaleIn 0.6s ease-out',
                        'pulse-glow': 'pulseGlow 3s ease-in-out infinite',
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes glow {
            from { box-shadow: 0 0 20px rgba(124, 179, 66, 0.3); }
            to { box-shadow: 0 0 30px rgba(124, 179, 66, 0.6), 0 0 40px rgba(0, 188, 212, 0.3); }
        }
        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes scaleIn {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        @keyframes pulseGlow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(124, 179, 66, 0.4), 0 0 40px rgba(0, 188, 212, 0.2);
                transform: scale(1);
            }
            50% {
                box-shadow: 0 0 30px rgba(124, 179, 66, 0.6), 0 0 60px rgba(0, 188, 212, 0.4);
                transform: scale(1.05);
            }
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        body {
            background: linear-gradient(135deg, #f1f8e9 0%, #e8f5e8 50%, #e0f2f1 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        /* Article content styling */
        .article-content {
            line-height: 1.8;
        }

        .article-content h1,
        .article-content h2,
        .article-content h3,
        .article-content h4,
        .article-content h5,
        .article-content h6 {
            color: #2E7D32;
            margin-top: 1.5em;
            margin-bottom: 0.5em;
            font-weight: 600;
        }

        .article-content h1 { font-size: 2em; }
        .article-content h2 { font-size: 1.75em; }
        .article-content h3 { font-size: 1.5em; }

        .article-content p {
            margin-bottom: 1em;
        }

        .article-content ul,
        .article-content ol {
            margin-bottom: 1em;
            padding-left: 2em;
        }

        .article-content li {
            margin-bottom: 0.5em;
        }

        .article-content blockquote {
            border-left: 4px solid #7CB342;
            padding-left: 1em;
            margin: 1.5em 0;
            font-style: italic;
            color: #2E7D32;
        }

        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1em 0;
        }

        .article-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1em 0;
        }

        .article-content th,
        .article-content td {
            border: 1px solid #e0e0e0;
            padding: 0.5em;
        }

        .article-content th {
            background-color: #f5f5f5;
            font-weight: 600;
        }

        /* Footer gradient background */
        .gradient-bg {
            background: linear-gradient(135deg, #2E7D32 0%, #0097A7 50%, #00BCD4 100%);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="glass-effect animate-fade-in">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <div class="flex items-center space-x-2 animate-scale-in">
                    <a href="{{ route('welcome') }}" class="flex items-center group">
                        <div class="h-16 w-16 rounded-full flex items-center justify-center animate-pulse-glow group-hover:scale-110 transition-transform duration-300 overflow-hidden">
                            <img src="/images/logo.png" alt="EcoEvents Logo" class="h-14 w-14 object-contain">
                        </div>
                        <span class="ml-2 text-xl font-bold bg-gradient-to-r from-logo-forest to-logo-teal bg-clip-text text-transparent">EcoEvents</span>
                    </a>
                </div>

                <!-- Navigation -->
                <div class="hidden md:flex space-x-2 animate-slide-up">
                    <a href="{{ route('welcome') }}" class="text-logo-forest hover:bg-logo-green/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-green">Accueil</a>
                    <a href="{{ route('welcome') }}#evenements" class="text-logo-forest hover:bg-logo-teal/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-teal">Événements</a>
                    <a href="{{ route('articles.index') }}" class="text-logo-forest hover:bg-logo-green/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-green">Articles</a>
                    <a href="{{ route('welcome') }}#features" class="text-logo-forest hover:bg-logo-teal/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-teal">Fonctionnalités</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-logo-forest hover:bg-logo-green/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-green">Dashboard</a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-logo-forest hover:bg-logo-teal/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-teal">Déconnexion</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-logo-forest hover:bg-logo-teal/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-teal">Connexion</a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-logo-green to-logo-teal text-white hover:from-logo-lime hover:to-logo-dark-teal px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg">S'inscrire</a>
                    @endauth
                </div>

                <div class="md:hidden">
                    <button class="text-logo-forest focus:outline-none glass-effect p-2 rounded-lg hover:bg-white/20 transition-all duration-300">☰</button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="relative z-10">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="gradient-bg text-white mt-16 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="floating-orb w-96 h-96 -top-48 -left-48" style="animation-delay: 1s; background: linear-gradient(45deg, rgba(124, 179, 66, 0.3), rgba(0, 188, 212, 0.2));"></div>
            <div class="floating-orb w-64 h-64 top-1/2 -right-32" style="animation-delay: 3s; background: linear-gradient(45deg, rgba(0, 151, 167, 0.3), rgba(46, 125, 50, 0.2));"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="glass-card rounded-2xl p-6 hover:bg-white/10 transition-all duration-300 animate-fade-in">
                    <h3 class="text-xl font-bold mb-4 text-cyan-100">À propos</h3>
                    <p class="text-gray-200 leading-relaxed">
                        EcoEvents est une plateforme dédiée à la promotion d'événements écologiques et durables.
                        Rejoignez notre communauté et participez à la protection de notre planète.
                    </p>
                </div>

                <div class="glass-card rounded-2xl p-6 hover:bg-white/10 transition-all duration-300 animate-fade-in" style="animation-delay: 0.2s;">
                    <h3 class="text-xl font-bold mb-4 text-cyan-100">Liens rapides</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('welcome') }}" class="hover:text-cyan-200 transition-colors duration-300 hover:translate-x-2 inline-block">Accueil</a></li>
                        <li><a href="{{ route('welcome') }}#evenements" class="hover:text-cyan-200 transition-colors duration-300 hover:translate-x-2 inline-block">Événements</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-cyan-200 transition-colors duration-300 hover:translate-x-2 inline-block">Articles</a></li>
                        <li><a href="{{ route('welcome') }}#features" class="hover:text-cyan-200 transition-colors duration-300 hover:translate-x-2 inline-block">Fonctionnalités</a></li>
                        <li><a href="{{ route('dashboard') }}" class="hover:text-cyan-200 transition-colors duration-300 hover:translate-x-2 inline-block">Dashboard</a></li>
                    </ul>
                </div>

                <div class="glass-card rounded-2xl p-6 hover:bg-white/10 transition-all duration-300 animate-fade-in" style="animation-delay: 0.4s;">
                    <h3 class="text-xl font-bold mb-4 text-cyan-100">Contact</h3>
                    <p class="text-gray-200 mb-2">Email: contact@ecoevents.com</p>
                    <p class="text-gray-200 mb-4">Tel: +216 00 000 000</p>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="hover:text-cyan-200 transition-all duration-300 hover:scale-125 hover:rotate-12">
                            <div class="w-10 h-10 glass-effect rounded-full flex items-center justify-center hover:bg-logo-teal/20 hover:shadow-lg hover:shadow-logo-teal/30">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </div>
                        </a>
                        <a href="#" class="hover:text-cyan-200 transition-all duration-300 hover:scale-125 hover:rotate-12">
                            <div class="w-10 h-10 glass-effect rounded-full flex items-center justify-center hover:bg-logo-green/20 hover:shadow-lg hover:shadow-logo-green/30">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-12 border-t border-white/20 pt-6 text-center">
                <div class="glass-effect rounded-full px-6 py-3 inline-block">
                    <p class="text-cyan-100 text-sm">&copy; 2025 EcoEvents. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>