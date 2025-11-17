<nav class="glass-effect fixed top-0 left-0 right-0 z-50 animate-fade-in">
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

            <!-- Navigation Links -->
            <div class="hidden md:flex space-x-2 animate-slide-up">
                <a href="{{ route('home') }}" class="text-logo-forest hover:bg-logo-green/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-green">Accueil</a>
                <a href="#evenements" class="text-logo-forest hover:bg-logo-teal/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-teal">Événements</a>
                <a href="#modules" class="text-logo-forest hover:bg-logo-green/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-green">Fonctionnalités</a>
                <a href="#statistiques" class="text-logo-forest hover:bg-logo-teal/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-teal">Impact</a>
                <a href="#temoignages" class="text-logo-forest hover:bg-logo-green/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-green">Témoignages</a>
                
                @auth
                    <!-- Utilisateur connecté - Accès aux modules -->
                    <div class="relative group" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 text-logo-forest hover:bg-logo-teal/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v18m6-18v18"/>
                            </svg>
                            <span>Modules</span>
                            <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        
                        <!-- Dropdown Modules -->
                        <div x-show="open" @click.outside="open = false" 
                             class="absolute top-full left-0 mt-2 w-64  bg-white rounded-2xl shadow-xl border border-white/20 py-2 z-50"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform -translate-y-2"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 transform translate-y-0"
                             x-transition:leave-end="opacity-0 transform -translate-y-2">
                            
                            <!-- Gestion des Événements -->
                            <div class="px-4 py-2 border-b border-white/10">
                                <p class="text-xs font-semibold text-logo-forest/60 uppercase tracking-wide mb-1">Gestion des Événements</p>
                                <a href="{{ route('events.index') }}" class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-logo-green/10 transition-all duration-200 group">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-logo-green to-logo-lime flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-logo-forest">Événements & Catégories</p>
                                        <p class="text-xs text-logo-forest/50">Créer et organiser</p>
                                    </div>
                                </a>
                            </div>

                            <!-- Gestion des Participants -->
                            <div class="px-4 py-2 border-b border-white/10">
    <p class="text-xs font-semibold text-logo-forest/60 uppercase tracking-wide mb-1">Communauté</p>
    
    @if(auth()->user()->isOrganizer() || auth()->user()->isAdmin())
        <!-- Show only for organizers and admins -->
        <a href="{{ route('registrations.index') }}" class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-logo-teal/10 transition-all duration-200 group">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-logo-teal to-logo-dark-teal flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A2.01 2.01 0 0 0 18.06 7h-.12a2 2 0 0 0-1.9 1.37L13.5 16H16v6h4zm-7.5-10.5c.83 0 1.5-.67 1.5-1.5s-.67-1.5-1.5-1.5S11 9.17 11 10s.67 1.5 1.5 1.5zM5.5 6c1.11 0 2-.89 2-2s-.89-2-2-2-2 .89-2 2 .89 2 2 2zm2 16v-7H9V9c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v6h1.5v7h4zm6.5 0v-4h1v-4c0-.55-.45-1-1-1h-2c-.55 0-1 .45-1 1v4h1v4h2z"/>
                </svg>
            </div>
            
            <div>
                <p class="text-sm font-medium text-logo-forest">Participants & Inscriptions</p>
                <p class="text-xs text-logo-forest/50">Gérer les inscriptions</p>
            </div>
        </a>
    @else
        <!-- Show only for participants -->
        <a href="{{ route('registrations.my-registrations') }}" class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-logo-teal/10 transition-all duration-200 group">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-logo-teal to-logo-dark-teal flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A2.01 2.01 0 0 0 18.06 7h-.12a2 2 0 0 0-1.9 1.37L13.5 16H16v6h4zm-7.5-10.5c.83 0 1.5-.67 1.5-1.5s-.67-1.5-1.5-1.5S11 9.17 11 10s.67 1.5 1.5 1.5zM5.5 6c1.11 0 2-.89 2-2s-.89-2-2-2-2 .89-2 2 .89 2 2 2zm2 16v-7H9V9c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v6h1.5v7h4zm6.5 0v-4h1v-4c0-.55-.45-1-1-1h-2c-.55 0-1 .45-1 1v4h1v4h2z"/>
                </svg>
            </div>
            
            <div>
                <p class="text-sm font-medium text-logo-forest">Mes inscriptions</p>
                <p class="text-xs text-logo-forest/50">Voir mes inscriptions</p>
            </div>
        </a>
    @endif
</div>

                            <!-- Communication -->
                            <div class="px-4 py-2 border-b border-white/10">
                                <p class="text-xs font-semibold text-logo-forest/60 uppercase tracking-wide mb-1">Communication</p>
                                <a href="#" class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-logo-forest/10 transition-all duration-200 group">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-logo-forest to-logo-green flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M18 4l2 4h-3l-2-4h-2l2 4h-3l-2-4H8l2 4H7L5 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4h-4z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-logo-forest">Articles & Communication</p>
                                        <p class="text-xs text-logo-forest/50">Blog et newsletters</p>
                                    </div>
                                </a>
                            </div>

                            <!-- Partenaires -->
                            <div class="px-4 py-2 border-b border-white/10">
                                <a href="#" class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-logo-lime/10 transition-all duration-200 group">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-logo-lime to-logo-green flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A2.01 2.01 0 0 0 18.06 7h-.12a2 2 0 0 0-1.9 1.37L13.5 16H16v6h4zm-7.5-10.5c.83 0 1.5-.67 1.5-1.5s-.67-1.5-1.5-1.5S11 9.17 11 10s.67 1.5 1.5 1.5zM5.5 6c1.11 0 2-.89 2-2s-.89-2-2-2-2 .89-2 2 .89 2 2 2zm2 16v-7H9V9c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v6h1.5v7h4zm6.5 0v-4h1v-4c0-.55-.45-1-1-1h-2c-.55 0-1 .45-1 1v4h1v4h2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-logo-forest">Partenaires & Associations</p>
                                        <p class="text-xs text-logo-forest/50">Réseau et collaboration</p>
                                    </div>
                                </a>
                            </div>

                            <!-- Ressources -->
                            <div class="px-4 py-2 border-b border-white/10">
                                <a href="#" class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-logo-dark-teal/10 transition-all duration-200 group">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-logo-dark-teal to-logo-teal flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-logo-forest">Ressources & Éducation</p>
                                        <p class="text-xs text-logo-forest/50">Guides et formations</p>
                                    </div>
                                </a>
                            </div>

                            <!-- Administration -->
                            <div class="px-4 py-2">
                                <a href="#" class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-gradient-to-r hover:from-logo-green/10 hover:to-logo-teal/10 transition-all duration-200 group">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-logo-green to-logo-teal flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-logo-forest">Tableau de Bord Admin</p>
                                        <p class="text-xs text-logo-forest/50">Analytics et gestion</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Avatar utilisateur avec dropdown -->
                    <div class="relative" x-data="{ userOpen: false }">
                        <button @click="userOpen = !userOpen" class="flex items-center space-x-2 text-logo-forest hover:bg-logo-green/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105">
                            <div class="h-8 w-8 rounded-full bg-gradient-to-r from-logo-teal to-logo-dark-teal flex items-center justify-center text-white text-sm font-medium">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': userOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        
                        <!-- Dropdown Utilisateur -->
                        <div x-show="userOpen" @click.outside="userOpen = false" 
                             class="absolute top-full right-0 mt-2 w-48 glass-card rounded-2xl shadow-xl border border-white/20 backdrop-blur-xl py-2 z-50"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform -translate-y-2"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 transform translate-y-0"
                             x-transition:leave-end="opacity-0 transform -translate-y-2">
                            
                            <!-- Profile -->
                            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-2 hover:bg-logo-green/10 transition-all duration-200 group">
                                <div class="w-6 h-6 rounded-lg bg-gradient-to-r from-logo-green to-logo-lime flex items-center justify-center">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-logo-forest">Profile</span>
                            </a>
                            
                            <!-- Séparateur -->
                            <div class="border-t border-white/10 my-1"></div>
                            
                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center space-x-3 w-full px-4 py-2 hover:bg-red-500/10 transition-all duration-200 group text-red-600">
                                    <div class="w-6 h-6 rounded-lg bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-medium">Déconnexion</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Utilisateur non connecté -->
                    <a href="{{ route('login') }}" class="text-logo-forest hover:bg-logo-teal/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-teal">Connexion</a>
                    <a href="{{ route('register') }}" class="bg-gradient-to-r from-logo-green to-logo-teal text-white hover:from-logo-lime hover:to-logo-dark-teal px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg">S'inscrire</a>
                @endauth
            </div>

            <!-- Menu Mobile -->
            <div class="md:hidden">
                <button class="text-logo-forest focus:outline-none glass-effect p-2 rounded-lg hover:bg-white/20 transition-all duration-300" id="mobileMenuButton">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menu Mobile Dropdown -->
        <div class="md:hidden hidden glass-card rounded-2xl mt-2 p-4" id="mobileMenu">
            <div class="space-y-2">
                <a href="{{ route('home') }}" class="block text-logo-forest hover:bg-logo-green/20 px-4 py-2 rounded-lg transition-all duration-300">Accueil</a>
                <a href="{{ route('events.index') }}" class="block text-logo-forest hover:bg-logo-teal/20 px-4 py-2 rounded-lg transition-all duration-300">Événements</a>
                
                @auth
    @if(auth()->user()->isParticipant())
        <li class="nav-item">
            <a class="nav-link" href="{{ route('registrations.my-registrations') }}">
                My Registrations
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('my-attendance') }}">
                My Attendance
            </a>
        </li>
    @endif
    
    @if(auth()->user()->isOrganizer())
        <li class="nav-item">
            <a class="nav-link" href="{{ route('registrations.index') }}">
                All Registrations
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('attendances.index') }}">
                Attendances
            </a>
        </li>
    @endif
@endauth

<a href="#modules" class="block text-logo-forest hover:bg-logo-green/20 px-4 py-2 rounded-lg transition-all duration-300">Fonctionnalités</a>
                <a href="#statistiques" class="block text-logo-forest hover:bg-logo-teal/20 px-4 py-2 rounded-lg transition-all duration-300">Impact</a>
                <a href="#temoignages" class="block text-logo-forest hover:bg-logo-green/20 px-4 py-2 rounded-lg transition-all duration-300">Témoignages</a>
                
                @auth
                    <!-- Modules pour mobile -->
                    <div class="border-t border-white/20 pt-2 mt-2">
                        <p class="text-xs font-semibold text-logo-forest/60 uppercase tracking-wide mb-2 px-2">Modules</p>
                        <a href="{{ route('events.index') }}" class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-logo-green/10 transition-all duration-200 mb-1">
                            <div class="w-6 h-6 rounded bg-gradient-to-r from-logo-green to-logo-lime flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                                </svg>
                            </div>
                            <span class="text-sm text-logo-forest">Événements</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-logo-teal/10 transition-all duration-200 mb-1">
                            <div class="w-6 h-6 rounded bg-gradient-to-r from-logo-teal to-logo-dark-teal flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A2.01 2.01 0 0 0 18.06 7h-.12a2 2 0 0 0-1.9 1.37L13.5 16H16v6h4z"/>
                                </svg>
                            </div>
                            <span class="text-sm text-logo-forest">Participants</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-logo-forest/10 transition-all duration-200 mb-1">
                            <div class="w-6 h-6 rounded bg-gradient-to-r from-logo-forest to-logo-green flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 4l2 4h-3l-2-4h-2l2 4h-3l-2-4H8l2 4H7L5 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4h-4z"/>
                                </svg>
                            </div>
                            <span class="text-sm text-logo-forest">Articles</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-logo-lime/10 transition-all duration-200 mb-1">
                            <div class="w-6 h-6 rounded bg-gradient-to-r from-logo-lime to-logo-green flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A2.01 2.01 0 0 0 18.06 7h-.12a2 2 0 0 0-1.9 1.37L13.5 16H16v6h4z"/>
                                </svg>
                            </div>
                            <span class="text-sm text-logo-forest">Partenaires</span>
                        </a>
                    </div>

                    <!-- Menu utilisateur pour mobile -->
                    <div class="border-t border-white/20 pt-2 mt-2">
                        <div class="flex items-center space-x-2 px-2 py-2 text-logo-forest">
                            <div class="h-8 w-8 rounded-full bg-gradient-to-r from-logo-teal to-logo-dark-teal flex items-center justify-center text-white text-sm font-medium">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span>{{ Auth::user()->name }}</span>
                        </div>
                        
                        <!-- Profile mobile -->
                        <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-2 hover:bg-logo-green/10 transition-all duration-200 group">
                            <div class="w-6 h-6 rounded bg-gradient-to-r from-logo-green to-logo-lime flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <span class="text-sm text-logo-forest">Profile</span>
                        </a>
                        
                        <!-- Logout mobile -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center space-x-3 w-full px-4 py-2 hover:bg-red-500/10 transition-all duration-200 group text-red-600">
                                <div class="w-6 h-6 rounded bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                </div>
                                <span class="text-sm">Déconnexion</span>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="block text-logo-forest hover:bg-logo-teal/20 px-4 py-2 rounded-lg transition-all duration-300">Connexion</a>
                    <a href="{{ route('register') }}" class="block text-center bg-gradient-to-r from-logo-green to-logo-teal text-white px-4 py-2 rounded-lg transition-all duration-300 hover:shadow-lg">S'inscrire</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Alpine.js pour les dropdowns -->
<script src="//unpkg.com/alpinejs" defer></script>

<script>
    // Gestion du menu mobile
    document.getElementById('mobileMenuButton').addEventListener('click', function() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    });

    // Fermer le menu en cliquant à l'extérieur
    document.addEventListener('click', function(event) {
        const menu = document.getElementById('mobileMenu');
        const button = document.getElementById('mobileMenuButton');
        
        if (!menu.contains(event.target) && !button.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });
</script>