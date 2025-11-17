<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoEvents - Plateforme d'Événements Écologiques</title>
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
        
        .gradient-bg {
            background: linear-gradient(135deg, #2E7D32 0%, #0097A7 50%, #00BCD4 100%);
        }
        
        .floating-orb {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(45deg, rgba(124, 179, 66, 0.3), rgba(0, 188, 212, 0.2));
            filter: blur(2px);
            animation: float 8s ease-in-out infinite;
        }
        
        body {
            background: linear-gradient(135deg, #f1f8e9 0%, #e8f5e8 50%, #e0f2f1 100%);
            min-height: 100vh;
        }
        
        @keyframes titleGlow {
            0%, 100% { 
                filter: drop-shadow(0 0 20px rgba(124, 179, 66, 0.3));
            }
            50% { 
                filter: drop-shadow(0 0 30px rgba(124, 179, 66, 0.5)) 
                        drop-shadow(0 0 40px rgba(0, 188, 212, 0.3));
            }
        }
        
        .title-glow {
            animation: titleGlow 3s ease-in-out infinite;
        }

        .stat-card {
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .module-icon {
            transition: all 0.3s ease;
        }
        
        .module-card:hover .module-icon {
            transform: scale(1.1) rotate(5deg);
        }
    </style>
</head>
<body class="relative overflow-x-hidden">
    <!-- Floating Orbs -->
    <div class="floating-orb w-64 h-64 -top-32 -left-32 opacity-30" style="animation-delay: 0s;"></div>
    <div class="floating-orb w-48 h-48 top-1/4 -right-24 opacity-20" style="animation-delay: 2s;"></div>
    <div class="floating-orb w-32 h-32 bottom-1/4 left-1/4 opacity-25" style="animation-delay: 4s;"></div>

   
    <!-- Hero Section -->
    <section id="accueil" class="relative min-h-screen flex items-center justify-center px-4">
        <div class="max-w-7xl mx-auto text-center animate-slide-up">
            <h1 class="text-7xl md:text-8xl lg:text-9xl font-black bg-gradient-to-r from-logo-green via-logo-teal to-logo-forest bg-clip-text text-transparent mb-4 tracking-tight title-glow">
                EcoEvents
            </h1>
            <p class="text-2xl md:text-3xl lg:text-4xl text-logo-forest/90 mb-6 font-light">
                Votre point de rencontre pour un 
                <span class="font-semibold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">avenir durable</span>
            </p>
            <p class="text-xl text-logo-forest/70 mb-12 max-w-3xl mx-auto leading-relaxed">
                Organisez et participez à des événements écologiques qui sensibilisent et mobilisent 
                autour de la protection de l'environnement.
            </p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="#evenements" class="group glass-effect px-8 py-4 rounded-full text-logo-forest font-semibold hover:bg-logo-green/20 hover:scale-105 transition-all duration-300 border border-logo-green/30 flex items-center">
                    Découvrir les événements
                </a>
               <a href="{{ route('login') }}" 
   class="group bg-gradient-to-r from-logo-green to-logo-teal px-8 py-4 rounded-full text-white font-semibold hover:scale-105 transition-all duration-300 flex items-center">
   Rejoindre notre communauté
</a>

            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section id="statistiques" class="py-20 px-4 bg-white/50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16 animate-fade-in">
                <h2 class="text-4xl font-bold bg-gradient-to-r from-logo-forest to-logo-teal bg-clip-text text-transparent mb-6">
                    Notre Impact Collectif
                </h2>
                <p class="text-lg text-logo-forest/70 max-w-2xl mx-auto">
                    Des chiffres qui témoignent de l'engagement de notre communauté pour la planète
                </p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="stat-card glass-card rounded-2xl p-8 text-center hover:scale-105 transition-all duration-300">
                    <div class="text-4xl font-bold text-logo-green mb-2">150+</div>
                    <div class="text-logo-forest/70">Événements organisés</div>
                </div>
                <div class="stat-card glass-card rounded-2xl p-8 text-center hover:scale-105 transition-all duration-300">
                    <div class="text-4xl font-bold text-logo-teal mb-2">5K+</div>
                    <div class="text-logo-forest/70">Participants actifs</div>
                </div>
                <div class="stat-card glass-card rounded-2xl p-8 text-center hover:scale-105 transition-all duration-300">
                    <div class="text-4xl font-bold text-logo-forest mb-2">50+</div>
                    <div class="text-logo-forest/70">Villes couvertes</div>
                </div>
                <div class="stat-card glass-card rounded-2xl p-8 text-center hover:scale-105 transition-all duration-300">
                    <div class="text-4xl font-bold text-logo-lime mb-2">10T+</div>
                    <div class="text-logo-forest/70">Déchets collectés</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Upcoming Events Section -->
    <section id="evenements" class="py-20 px-4 bg-gradient-to-r from-glass-green to-glass-teal">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16 animate-fade-in">
                <h2 class="text-4xl font-bold bg-gradient-to-r from-logo-forest to-logo-teal bg-clip-text text-transparent mb-6">
                    Événements à Venir
                </h2>
                <p class="text-lg text-logo-forest/70 max-w-2xl mx-auto">
                    Découvrez les prochains rendez-vous écologiques près de chez vous
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Event 1 -->
                <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 transition-all duration-300 group">
                    <div class="h-48 bg-cover bg-center relative overflow-hidden">
                        <img src="{{ asset('images/events/beach-cleanup.jpg') }}" alt="Nettoyage des plages" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute top-4 right-4">
                            <span class="bg-logo-green/90 text-white px-3 py-1 rounded-full text-sm font-medium backdrop-blur-sm">
                                Nettoyage
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-logo-forest mb-2">Nettoyage des Plages</h3>
                        <p class="text-logo-forest/70 mb-4">Rejoignez-nous pour nettoyer les côtes et sensibiliser à la pollution marine.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-logo-teal font-medium">15 Mars 2025</span>
                            <span class="text-logo-green text-sm">Gratuit</span>
                        </div>
                    </div>
                </div>

                <!-- Event 2 -->
                <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 transition-all duration-300 group">
                    <div class="h-48 bg-cover bg-center relative overflow-hidden">
                        <img src="{{ asset('images/events/climate-conference.jpg') }}" alt="Conférence sur le climat" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute top-4 right-4">
                            <span class="bg-logo-teal/90 text-white px-3 py-1 rounded-full text-sm font-medium backdrop-blur-sm">
                                Conférence
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-logo-forest mb-2">Conférence Climat</h3>
                        <p class="text-logo-forest/70 mb-4">Échanges avec des experts sur les enjeux climatiques actuels et futurs.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-logo-teal font-medium">22 Mars 2025</span>
                            <span class="text-logo-green text-sm">Gratuit</span>
                        </div>
                    </div>
                </div>

                <!-- Event 3 -->
                <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 transition-all duration-300 group">
                    <div class="h-48 bg-cover bg-center relative overflow-hidden">
                        <img src="{{ asset('images/events/tree-planting.jpg') }}" alt="Plantation d'arbres" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute top-4 right-4">
                            <span class="bg-logo-forest/90 text-white px-3 py-1 rounded-full text-sm font-medium backdrop-blur-sm">
                                Reforestation
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-logo-forest mb-2">Plantation d'Arbres</h3>
                        <p class="text-logo-forest/70 mb-4">Participez à la reforestation urbaine et contribuez à améliorer la qualité de l'air.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-logo-teal font-medium">5 Avril 2025</span>
                            <span class="text-logo-green text-sm">Gratuit</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('register') }}" class="glass-effect px-8 py-4 rounded-full text-logo-forest font-semibold hover:bg-logo-teal/20 hover:scale-105 transition-all duration-300 border border-logo-teal/30 inline-flex items-center">
                    Voir tous les événements
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Platform Modules Section - Version Simplifiée -->
  <!-- Platform Modules Section -->
<section id="modules" class="py-20 px-4 bg-gradient-to-br from-glass-green/50 to-glass-teal/30">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 animate-fade-in">
            <h2 class="text-4xl font-bold bg-gradient-to-r from-logo-forest to-logo-teal bg-clip-text text-transparent mb-6">
                Modules de la Plateforme
            </h2>
            <p class="text-lg text-logo-forest/70 max-w-2xl mx-auto">
                Découvrez les fonctionnalités complètes conçues pour optimiser votre expérience écologique
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Module 1: Événements & Catégories -->
            <div class="group relative">
                <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 transition-all duration-500 h-full">
                    <div class="h-48 bg-cover bg-center relative overflow-hidden">
                        <img src="{{ asset('images/modules/events-icon.jpg') }}" 
                             alt="Événements et Catégories" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-br from-logo-green/20 to-logo-teal/10"></div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/20 backdrop-blur-sm text-logo-forest px-3 py-1 rounded-full text-sm font-medium border border-white/30">
                                Module 1
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-2xl font-bold text-logo-forest">Événements & Catégories</h3>
                            <div class="w-12 h-12 bg-gradient-to-r from-logo-green to-logo-lime rounded-xl flex items-center justify-center ml-4">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-logo-forest/70 mb-4 leading-relaxed">
                            Système complet de création, organisation et découverte d'événements écologiques avec catégorisation intelligente.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-logo-green/10 text-logo-green px-3 py-1 rounded-full text-xs font-medium">Création</span>
                            <span class="bg-logo-teal/10 text-logo-teal px-3 py-1 rounded-full text-xs font-medium">Catégories</span>
                            <span class="bg-logo-forest/10 text-logo-forest px-3 py-1 rounded-full text-xs font-medium">Recherche</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Module 2: Participants & Inscriptions -->
            <div class="group relative">
                <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 transition-all duration-500 h-full">
                    <div class="h-48 bg-cover bg-center relative overflow-hidden">
                        <img src="{{ asset('images/modules/participants-icon.jpg') }}" 
                             alt="Participants et Inscriptions" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-br from-logo-teal/20 to-logo-dark-teal/10"></div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/20 backdrop-blur-sm text-logo-forest px-3 py-1 rounded-full text-sm font-medium border border-white/30">
                                Module 2
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-2xl font-bold text-logo-forest">Participants & Inscriptions</h3>
                            <div class="w-12 h-12 bg-gradient-to-r from-logo-teal to-logo-dark-teal rounded-xl flex items-center justify-center ml-4">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A2.01 2.01 0 0 0 18.06 7h-.12a2 2 0 0 0-1.9 1.37L13.5 16H16v6h4zm-7.5-10.5c.83 0 1.5-.67 1.5-1.5s-.67-1.5-1.5-1.5S11 9.17 11 10s.67 1.5 1.5 1.5zM5.5 6c1.11 0 2-.89 2-2s-.89-2-2-2-2 .89-2 2 .89 2 2 2zm2 16v-7H9V9c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v6h1.5v7h4zm6.5 0v-4h1v-4c0-.55-.45-1-1-1h-2c-.55 0-1 .45-1 1v4h1v4h2z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-logo-forest/70 mb-4 leading-relaxed">
                            Gestion simplifiée des inscriptions, suivi des participants et outils de communication avancés.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-logo-teal/10 text-logo-teal px-3 py-1 rounded-full text-xs font-medium">Inscriptions</span>
                            <span class="bg-logo-green/10 text-logo-green px-3 py-1 rounded-full text-xs font-medium">Gestion</span>
                            <span class="bg-logo-forest/10 text-logo-forest px-3 py-1 rounded-full text-xs font-medium">Communication</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Module 3: Articles & Communication -->
            <div class="group relative">
                <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 transition-all duration-500 h-full">
                    <div class="h-48 bg-cover bg-center relative overflow-hidden">
                        <img src="{{ asset('images/modules/articles-communication.jpg') }}" 
                             alt="Articles et Communication" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-br from-logo-forest/20 to-logo-green/10"></div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/20 backdrop-blur-sm text-logo-forest px-3 py-1 rounded-full text-sm font-medium border border-white/30">
                                Module 3
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-2xl font-bold text-logo-forest">Articles & Communication</h3>
                            <div class="w-12 h-12 bg-gradient-to-r from-logo-forest to-logo-green rounded-xl flex items-center justify-center ml-4">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 4l2 4h-3l-2-4h-2l2 4h-3l-2-4H8l2 4H7L5 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4h-4z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-logo-forest/70 mb-4 leading-relaxed">
                            Publication d'articles, partage d'actualités écologiques et outils de communication intégrés.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-logo-forest/10 text-logo-forest px-3 py-1 rounded-full text-xs font-medium">Blog</span>
                            <span class="bg-logo-teal/10 text-logo-teal px-3 py-1 rounded-full text-xs font-medium">Newsletter</span>
                            <span class="bg-logo-green/10 text-logo-green px-3 py-1 rounded-full text-xs font-medium">Réseaux</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Module 4: Partenaires & Associations -->
            <div class="group relative">
                <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 transition-all duration-500 h-full">
                    <div class="h-48 bg-cover bg-center relative overflow-hidden">
                        <img src="{{ asset('images/modules/partners-associations.jpg') }}" 
                             alt="Partenaires et Associations" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-br from-logo-lime/20 to-logo-green/10"></div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/20 backdrop-blur-sm text-logo-forest px-3 py-1 rounded-full text-sm font-medium border border-white/30">
                                Module 4
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-2xl font-bold text-logo-forest">Partenaires & Associations</h3>
                            <div class="w-12 h-12 bg-gradient-to-r from-logo-lime to-logo-green rounded-xl flex items-center justify-center ml-4">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A2.01 2.01 0 0 0 18.06 7h-.12a2 2 0 0 0-1.9 1.37L13.5 16H16v6h4zm-7.5-10.5c.83 0 1.5-.67 1.5-1.5s-.67-1.5-1.5-1.5S11 9.17 11 10s.67 1.5 1.5 1.5zM5.5 6c1.11 0 2-.89 2-2s-.89-2-2-2-2 .89-2 2 .89 2 2 2zm2 16v-7H9V9c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v6h1.5v7h4zm6.5 0v-4h1v-4c0-.55-.45-1-1-1h-2c-.55 0-1 .45-1 1v4h1v4h2z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-logo-forest/70 mb-4 leading-relaxed">
                            Réseau de collaboration avec d'autres organisations pour amplifier l'impact écologique.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-logo-lime/10 text-logo-lime px-3 py-1 rounded-full text-xs font-medium">Réseau</span>
                            <span class="bg-logo-teal/10 text-logo-teal px-3 py-1 rounded-full text-xs font-medium">Collaboration</span>
                            <span class="bg-logo-forest/10 text-logo-forest px-3 py-1 rounded-full text-xs font-medium">Annuaire</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Module 5: Ressources & Éducation -->
            <div class="group relative">
                <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 transition-all duration-500 h-full">
                    <div class="h-48 bg-cover bg-center relative overflow-hidden">
                        <img src="{{ asset('images/modules/resources-education.jpg') }}" 
                             alt="Ressources et Éducation" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-br from-logo-dark-teal/20 to-logo-teal/10"></div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/20 backdrop-blur-sm text-logo-forest px-3 py-1 rounded-full text-sm font-medium border border-white/30">
                                Module 5
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-2xl font-bold text-logo-forest">Ressources & Éducation</h3>
                            <div class="w-12 h-12 bg-gradient-to-r from-logo-dark-teal to-logo-teal rounded-xl flex items-center justify-center ml-4">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-logo-forest/70 mb-4 leading-relaxed">
                            Bibliothèque de ressources éducatives, guides pratiques et contenus formatifs sur l'écologie.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-logo-dark-teal/10 text-logo-dark-teal px-3 py-1 rounded-full text-xs font-medium">Guides</span>
                            <span class="bg-logo-green/10 text-logo-green px-3 py-1 rounded-full text-xs font-medium">Fiches</span>
                            <span class="bg-logo-teal/10 text-logo-teal px-3 py-1 rounded-full text-xs font-medium">Webinaires</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Module 6: Tableau de Bord Admin -->
            <div class="group relative">
                <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 transition-all duration-500 h-full">
                    <div class="h-48 bg-cover bg-center relative overflow-hidden">
                        <img src="{{ asset('images/modules/admin-dashboard.jpg') }}" 
                             alt="Tableau de Bord Administrateur" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-br from-logo-green/20 to-logo-teal/10"></div>
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/20 backdrop-blur-sm text-logo-forest px-3 py-1 rounded-full text-sm font-medium border border-white/30">
                                Module 6
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-2xl font-bold text-logo-forest">Tableau de Bord Admin</h3>
                            <div class="w-12 h-12 bg-gradient-to-r from-logo-green to-logo-teal rounded-xl flex items-center justify-center ml-4">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-logo-forest/70 mb-4 leading-relaxed">
                            Interface complète de gestion, analytics en temps réel et supervision des activités.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-logo-green/10 text-logo-green px-3 py-1 rounded-full text-xs font-medium">Analytics</span>
                            <span class="bg-logo-teal/10 text-logo-teal px-3 py-1 rounded-full text-xs font-medium">Gestion</span>
                            <span class="bg-logo-forest/10 text-logo-forest px-3 py-1 rounded-full text-xs font-medium">Rapports</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center mt-16">
            <div class="glass-effect rounded-2xl p-8 inline-block max-w-2xl">
                <h3 class="text-2xl font-bold text-logo-forest mb-4">Prêt à explorer toutes nos fonctionnalités ?</h3>
                <p class="text-logo-forest/70 mb-6">
                    Chaque module est conçu pour vous accompagner dans votre engagement écologique 
                    et faciliter l'organisation de vos événements.
                </p>
                <a href="{{ route('register') }}" class="bg-gradient-to-r from-logo-green to-logo-teal px-8 py-4 rounded-full text-white font-semibold hover:scale-105 hover:shadow-lg transition-all duration-300 inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Démarrer l'exploration
                </a>
            </div>
        </div>
    </div>
</section>

    <!-- Testimonials Section -->
    <section id="temoignages" class="py-20 px-4 bg-gradient-to-r from-glass-teal to-glass-green">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16 animate-fade-in">
                <h2 class="text-4xl font-bold bg-gradient-to-r from-logo-forest to-logo-teal bg-clip-text text-transparent mb-6">
                    Ils nous font confiance
                </h2>
                <p class="text-lg text-logo-forest/70 max-w-2xl mx-auto">
                    Découvrez les retours de notre communauté engagée
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="glass-card rounded-2xl p-8 hover:scale-105 transition-all duration-300">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-logo-green rounded-full flex items-center justify-center text-white font-bold mr-4">
                            ML
                        </div>
                        <div>
                            <h4 class="font-bold text-logo-forest">Marie Laurent</h4>
                            <p class="text-logo-forest/70 text-sm">Organisatrice d'événements</p>
                        </div>
                    </div>
                    <p class="text-logo-forest/70 italic">
                        "EcoEvents m'a permis de toucher une communauté engagée et de multiplier l'impact de mes actions écologiques."
                    </p>
                </div>
                <div class="glass-card rounded-2xl p-8 hover:scale-105 transition-all duration-300">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-logo-teal rounded-full flex items-center justify-center text-white font-bold mr-4">
                            TP
                        </div>
                        <div>
                            <h4 class="font-bold text-logo-forest">Thomas Petit</h4>
                            <p class="text-logo-forest/70 text-sm">Participant régulier</p>
                        </div>
                    </div>
                    <p class="text-logo-forest/70 italic">
                        "Grâce à EcoEvents, j'ai rencontré des personnes passionnées et j'ai pu m'impliquer concrètement pour l'environnement."
                    </p>
                </div>
                <div class="glass-card rounded-2xl p-8 hover:scale-105 transition-all duration-300">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-logo-forest rounded-full flex items-center justify-center text-white font-bold mr-4">
                            SA
                        </div>
                        <div>
                            <h4 class="font-bold text-logo-forest">Sarah Ahmed</h4>
                            <p class="text-logo-forest/70 text-sm">Éco-volontaire</p>
                        </div>
                    </div>
                    <p class="text-logo-forest/70 italic">
                        "La plateforme est intuitive et les événements sont bien organisés. Une vraie bouffée d'air frais !"
                    </p>
                </div>
            </div>
        </div>
    </section>

   <!-- Partners Section - Version Simplifiée -->
<section class="py-20 px-4 bg-gradient-to-r from-glass-forest to-glass-green">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 animate-fade-in">
            <h2 class="text-4xl font-bold bg-gradient-to-r from-logo-forest to-logo-teal bg-clip-text text-transparent mb-6">
                Nos Partenaires
            </h2>
            <p class="text-lg text-logo-forest/70 max-w-2xl mx-auto">
                Rejoints par les plus grandes organisations écologiques
            </p>
        </div>

        <!-- Carrousel de logos -->
        <div class="relative overflow-hidden">
            <div class="flex animate-marquee space-x-12 whitespace-nowrap py-8">
                <!-- Logos - Série 1 -->
                <div class="inline-flex items-center space-x-12">
                    <div class="flex items-center justify-center w-40 h-20 glass-card rounded-xl hover:scale-110 transition-all duration-300">
                        <img src="{{ asset('images/partners/greenact-logo.jpg') }}" alt="GreenAct" class="h-10 w-auto object-contain grayscale hover:grayscale-0 transition-all duration-300">
                    </div>
                    <div class="flex items-center justify-center w-40 h-20 glass-card rounded-xl hover:scale-110 transition-all duration-300">
                        <img src="{{ asset('images/partners/ecofuture-logo.png') }}" alt="EcoFuture" class="h-10 w-auto object-contain grayscale hover:grayscale-0 transition-all duration-300">
                    </div>
                    <div class="flex items-center justify-center w-40 h-20 glass-card rounded-xl hover:scale-110 transition-all duration-300">
                        <img src="{{ asset('images/partners/planetevert-logo.jpg') }}" alt="PlanèteVert" class="h-12 w-auto object-contain grayscale hover:grayscale-0 transition-all duration-300">
                    </div>
                    <div class="flex items-center justify-center w-40 h-20 glass-card rounded-xl hover:scale-110 transition-all duration-300">
                        <img src="{{ asset('images/partners/natureplus-logo.png') }}" alt="NaturePlus" class="h-8 w-auto object-contain grayscale hover:grayscale-0 transition-all duration-300">
                    </div>
                    <div class="flex items-center justify-center w-40 h-20 glass-card rounded-xl hover:scale-110 transition-all duration-300">
                        <img src="{{ asset('images/partners/ecoworld-logo.png') }}" alt="EcoWorld" class="h-10 w-auto object-contain grayscale hover:grayscale-0 transition-all duration-300">
                    </div>
                </div>
                
                <!-- Logos - Série 2 (dupliquée) -->
                <div class="inline-flex items-center space-x-12" aria-hidden="true">
                    <div class="flex items-center justify-center w-40 h-20 glass-card rounded-xl hover:scale-110 transition-all duration-300">
                        <img src="{{ asset('images/partners/greenact-logo.png') }}" alt="GreenAct" class="h-10 w-auto object-contain grayscale hover:grayscale-0 transition-all duration-300">
                    </div>
                    <div class="flex items-center justify-center w-40 h-20 glass-card rounded-xl hover:scale-110 transition-all duration-300">
                        <img src="{{ asset('images/partners/ecofuture-logo.png') }}" alt="EcoFuture" class="h-10 w-auto object-contain grayscale hover:grayscale-0 transition-all duration-300">
                    </div>
                    <div class="flex items-center justify-center w-40 h-20 glass-card rounded-xl hover:scale-110 transition-all duration-300">
                        <img src="{{ asset('images/partners/planetevert-logo.png') }}" alt="PlanèteVert" class="h-12 w-auto object-contain grayscale hover:grayscale-0 transition-all duration-300">
                    </div>
                    <div class="flex items-center justify-center w-40 h-20 glass-card rounded-xl hover:scale-110 transition-all duration-300">
                        <img src="{{ asset('images/partners/natureplus-logo.png') }}" alt="NaturePlus" class="h-8 w-auto object-contain grayscale hover:grayscale-0 transition-all duration-300">
                    </div>
                    <div class="flex items-center justify-center w-40 h-20 glass-card rounded-xl hover:scale-110 transition-all duration-300">
                        <img src="{{ asset('images/partners/ecoworld-logo.png') }}" alt="EcoWorld" class="h-10 w-auto object-contain grayscale hover:grayscale-0 transition-all duration-300">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
@keyframes marquee {
    0% {
        transform: translateX(0%);
    }
    100% {
        transform: translateX(-100%);
    }
}

.animate-marquee {
    animation: marquee 25s linear infinite;
}

/* Pause au survol */
.animate-marquee:hover {
    animation-play-state: paused;
}
</style>



    <!-- Final CTA Section -->
    <section class="py-20 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <div class="glass-card rounded-3xl p-12 hover:shadow-3xl transition-all duration-500">
                <h2 class="text-4xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent mb-6">
                    Prêt à faire la différence ?
                </h2>
                <p class="text-lg text-logo-forest/70 mb-8 leading-relaxed">
                    Rejoignez notre communauté d'acteurs du changement et participez à la construction d'un avenir plus durable. 
                    Créez votre compte en 30 secondes et commencez dès aujourd'hui.
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                    <a href="{{ route('register') }}" class="bg-gradient-to-r from-logo-green to-logo-teal px-8 py-4 rounded-full text-white font-semibold hover:scale-105 transition-all duration-300">
                        Créer mon compte gratuit
                    </a>
                    <a href="{{ route('login') }}" class="glass-effect px-8 py-4 rounded-full text-logo-forest font-semibold hover:bg-logo-green/20 hover:scale-105 transition-all duration-300 border border-logo-green/30">
                        J'ai déjà un compte
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="gradient-bg text-white mt-16 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="floating-orb w-96 h-96 -top-48 -left-48" style="animation-delay: 1s;"></div>
            <div class="floating-orb w-64 h-64 top-1/2 -right-32" style="animation-delay: 3s;"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 py-12 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="glass-card rounded-2xl p-6">
                    <h3 class="text-xl font-bold mb-4 text-cyan-100">EcoEvents</h3>
                    <p class="text-gray-200 leading-relaxed">
                        Votre plateforme pour des événements écologiques et durables.
                    </p>
                </div>

                <div class="glass-card rounded-2xl p-6">
                    <h3 class="text-xl font-bold mb-4 text-cyan-100">Navigation</h3>
                    <ul class="space-y-3">
                        <li><a href="#accueil" class="hover:text-cyan-200 transition-colors duration-300">Accueil</a></li>
                        <li><a href="#evenements" class="hover:text-cyan-200 transition-colors duration-300">Événements</a></li>
                        <li><a href="#features" class="hover:text-cyan-200 transition-colors duration-300">Fonctionnalités</a></li>
                        <li><a href="#statistiques" class="hover:text-cyan-200 transition-colors duration-300">Notre Impact</a></li>
                    </ul>
                </div>

                <div class="glass-card rounded-2xl p-6">
                    <h3 class="text-xl font-bold mb-4 text-cyan-100">Légal</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="hover:text-cyan-200 transition-colors duration-300">Mentions légales</a></li>
                        <li><a href="#" class="hover:text-cyan-200 transition-colors duration-300">Politique de confidentialité</a></li>
                        <li><a href="#" class="hover:text-cyan-200 transition-colors duration-300">CGU</a></li>
                        <li><a href="#" class="hover:text-cyan-200 transition-colors duration-300">Cookies</a></li>
                    </ul>
                </div>

                <div class="glass-card rounded-2xl p-6">
                    <h3 class="text-xl font-bold mb-4 text-cyan-100">Contact</h3>
                    <p class="text-gray-200 mb-2">contact@ecoevents.com</p>
                    <p class="text-gray-200 mb-4">+216 00 000 000</p>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="hover:text-cyan-200 transition-all duration-300">FB</a>
                        <a href="#" class="hover:text-cyan-200 transition-all duration-300">TW</a>
                        <a href="#" class="hover:text-cyan-200 transition-all duration-300">IG</a>
                    </div>
                </div>
            </div>

            <div class="mt-12 border-t border-white/20 pt-6 text-center">
                <p class="text-cyan-100 text-sm">&copy; 2025 EcoEvents. Tous droits réservés.</p>
            </div>
        </div>
    </footer>


</body>
</html>