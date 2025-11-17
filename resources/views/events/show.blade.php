<x-events-layout>
    <div class="min-h-screen py-12 bg-gradient-to-br from-logo-green/5 to-logo-teal/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header amélioré -->
            <div class="glass-card rounded-3xl p-8 mb-8 relative overflow-hidden">
                <!-- Background gradient -->
                <div class="absolute inset-0 bg-gradient-to-r from-logo-green/10 to-logo-teal/10"></div>
                <div class="relative z-10">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('events.index') }}" 
                               class="group p-3 rounded-2xl glass-card hover:bg-logo-green/20 transition-all duration-300 hover:scale-105">
                                <svg class="w-5 h-5 text-logo-teal group-hover:text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                            </a>
                            <div>
                                <div class="flex items-center gap-3 mb-2">
                                    <h1 class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                                        {{ $event->title }}
                                    </h1>
                                    <!-- Badge Statut amélioré -->
                                    <span class="px-3 py-1 text-sm rounded-full font-medium backdrop-blur-sm border
                                        @if($event->status == 'published') bg-logo-green/20 text-logo-green border-logo-green/30
                                        @elseif($event->status == 'draft') bg-gray-500/20 text-gray-600 border-gray-500/30
                                        @elseif($event->status == 'cancelled') bg-red-500/20 text-red-600 border-red-500/30
                                        @else bg-blue-500/20 text-blue-600 border-blue-500/30 @endif">
                                        {{ ucfirst($event->status) }}
                                    </span>
                                </div>
                                <p class="text-logo-forest/70 text-lg">Découvrez tous les détails de cet événement écologique</p>
                            </div>
                        </div>
                        
                        <!-- Actions Header -->
                        <div class="flex flex-wrap gap-3">
                            @auth
                                @if(auth()->user()->isAdmin() || auth()->id() === $event->user_id)
                                    <x-secondary-button class="hover:scale-105 transition-transform duration-300">
                                        <a href="{{ route('events.edit', $event) }}" class="flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Modifier
                                        </a>
                                    </x-secondary-button>
                                    
                                    @if(auth()->user()->isAdmin() || $event->registrations()->exists())
                                    <x-secondary-button class="hover:scale-105 transition-transform duration-300">
                                        <a href="{{ route('events.participants', $event) }}" class="flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                            Participants
                                        </a>
                                    </x-secondary-button>
                                    @endif
                                @endif
                                
                                <!-- Bouton Participer pour les participants -->
                                @if(auth()->user()->isParticipant() && $event->status === 'published')
                                    @php
                                        $isRegistered = auth()->user()->registrations()->where('event_id', $event->id)->exists();
                                    @endphp
                                    
                                    @if($isRegistered)
                                        <button class="px-6 py-3 bg-logo-green text-white rounded-xl flex items-center font-medium cursor-default hover:scale-105 transition-transform duration-300">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Déjà inscrit
                                        </button>
                                    @else
                                        <form action="{{ route('registrations.store') }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="event_id" value="{{ $event->id }}">
                                            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-logo-teal to-logo-green text-white rounded-xl font-medium hover:shadow-lg hover:shadow-logo-teal/30 transition-all duration-300 hover:scale-105 flex items-center">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                                </svg>
                                                Participer
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenu principal -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Colonne principale -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Hero Image améliorée -->
                    <div class="glass-card rounded-2xl overflow-hidden group">
                        @if($event->image)
                            <div class="relative h-80 bg-cover bg-center" style="background-image: url('{{ asset('storage/' . $event->image) }}')">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 text-white">
                                    <div class="flex items-center gap-2 mb-2">
                                        @if($event->category)
                                        <span class="px-3 py-1 rounded-full text-sm font-medium backdrop-blur-sm bg-white/20">
                                            {{ $event->category->icon }} {{ $event->category->name }}
                                        </span>
                                        @endif
                                        <span class="px-3 py-1 rounded-full text-sm font-medium backdrop-blur-sm bg-logo-green/80">
                                            {{ $event->date->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- Image par défaut améliorée -->
                            <div class="h-80 bg-gradient-to-br from-logo-green to-logo-teal flex items-center justify-center relative overflow-hidden">
                                <div class="absolute inset-0 bg-black/10"></div>
                                <div class="relative z-10 text-center text-white p-8">
                                    <svg class="w-16 h-16 mx-auto mb-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17,8C8,10 5.9,16.17 3.82,21.34L5.71,22L6.66,19.7C7.14,19.87 7.64,20 8,20C19,20 22,3 22,3C21,5 14,5.25 9,6.25C4,7.25 2,11.5 2,13.5C2,15.5 3.75,17.25 3.75,17.25C7,8 17,8 17,8Z"/>
                                    </svg>
                                    <h3 class="text-xl font-bold mb-2">{{ $event->title }}</h3>
                                    <p class="text-white/80">{{ $event->location }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Description avec mise en forme -->
                    <div class="glass-card rounded-2xl p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-2 h-8 bg-gradient-to-b from-logo-green to-logo-teal rounded-full"></div>
                            <h2 class="text-2xl font-bold text-logo-forest">À propos de cet événement</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-logo-forest/80 leading-relaxed">
                            <p class="whitespace-pre-line">{{ $event->description }}</p>
                        </div>
                    </div>

                    <!-- Informations détaillées avec icônes modernes -->
                    <div class="glass-card rounded-2xl p-8">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-2 h-8 bg-gradient-to-b from-logo-teal to-logo-dark-teal rounded-full"></div>
                            <h2 class="text-2xl font-bold text-logo-forest">Informations pratiques</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Colonne gauche -->
                            <div class="space-y-6">
                                <!-- Date et heure -->
                                <div class="flex items-start gap-4 p-4 rounded-xl bg-logo-green/5 hover:bg-logo-green/10 transition-colors duration-300">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-logo-green to-logo-teal flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-logo-forest mb-1">Date et heure</p>
                                        <p class="text-logo-forest/70">{{ $event->date->format('l d F Y') }}</p>
                                        <p class="text-logo-forest/60 text-sm">{{ $event->date->format('H:i') }}</p>
                                    </div>
                                </div>

                                <!-- Lieu -->
                                <div class="flex items-start gap-4 p-4 rounded-xl bg-logo-teal/5 hover:bg-logo-teal/10 transition-colors duration-300">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-logo-teal to-logo-dark-teal flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-logo-forest mb-1">Lieu</p>
                                        <p class="text-logo-forest/70">{{ $event->location }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Colonne droite -->
                            <div class="space-y-6">
                                <!-- Capacité -->
                                <div class="flex items-start gap-4 p-4 rounded-xl bg-logo-lime/5 hover:bg-logo-lime/10 transition-colors duration-300">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-logo-lime to-logo-green flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-logo-forest mb-1">Capacité</p>
                                        <p class="text-logo-forest/70">{{ $event->capacity }} participants maximum</p>
                                        @php
                                            $registeredCount = $event->registrations()->where('status', 'confirmed')->count();
                                            $remaining = $event->capacity - $registeredCount;
                                        @endphp
                                        <p class="text-logo-forest/60 text-sm">{{ $remaining }} places restantes</p>
                                    </div>
                                </div>

                                <!-- Prix -->
                                <div class="flex items-start gap-4 p-4 rounded-xl bg-logo-dark-teal/5 hover:bg-logo-dark-teal/10 transition-colors duration-300">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-logo-dark-teal to-logo-forest flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-logo-forest mb-1">Participation</p>
                                        <p class="text-logo-forest/70">
                                            @if($event->price > 0)
                                                {{ number_format($event->price, 2, ',', ' ') }} €
                                            @else
                                                <span class="text-logo-green font-semibold">Gratuit</span>
                                            @endif
                                        </p>
                                        <p class="text-logo-forest/60 text-sm">Inscription obligatoire</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar améliorée -->
                <div class="space-y-8">
                    <!-- Carte Organisateur -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Organisateur
                        </h3>
                        <div class="flex items-center gap-3 p-3 rounded-xl bg-white/50">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-logo-teal to-logo-green flex items-center justify-center text-white font-semibold">
                                {{ substr($event->user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-semibold text-logo-forest">{{ $event->user->name }}</p>
                                <p class="text-logo-forest/60 text-sm">Organisateur</p>
                            </div>
                        </div>
                    </div>

                    <!-- Carte Catégorie améliorée -->
                    @if($event->category)
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            Catégorie
                        </h3>
                        <div class="flex items-center gap-3 p-4 rounded-xl bg-white/50 border-l-4" style="border-left-color: {{ $event->category->color }}; background-color: {{ $event->category->color }}10;">
                            <div class="text-2xl">{{ $event->category->icon }}</div>
                            <div>
                                <p class="font-semibold text-logo-forest">{{ $event->category->name }}</p>
                                <p class="text-logo-forest/60 text-sm">{{ $event->category->description }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Carte Statistiques améliorée -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-logo-lime" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            Participation
                        </h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-logo-forest/70">Inscrits confirmés</span>
                                <span class="font-semibold text-logo-forest">{{ $registeredCount }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-logo-forest/70">Places restantes</span>
                                <span class="font-semibold text-logo-forest">{{ $remaining }}</span>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-logo-forest/60">Taux de remplissage</span>
                                    <span class="font-medium text-logo-forest">{{ $event->capacity > 0 ? round(($registeredCount / $event->capacity) * 100, 1) : 0 }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-logo-teal to-logo-green h-3 rounded-full transition-all duration-1000 ease-out" 
                                         style="width: {{ $event->capacity > 0 ? min(($registeredCount / $event->capacity) * 100, 100) : 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Carte Partage -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-4">Partager l'événement</h3>
                        <div class="grid grid-cols-2 gap-3">
                            <button onclick="shareOnFacebook()" class="p-3 rounded-xl bg-blue-500/10 text-blue-600 hover:bg-blue-500/20 transition-colors duration-300 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                                <span class="text-sm font-medium">Facebook</span>
                            </button>
                            <button onclick="shareOnTwitter()" class="p-3 rounded-xl bg-blue-400/10 text-blue-500 hover:bg-blue-400/20 transition-colors duration-300 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                                <span class="text-sm font-medium">Twitter</span>
                            </button>
                            <button onclick="copyEventLink()" class="p-3 rounded-xl bg-gray-500/10 text-gray-600 hover:bg-gray-500/20 transition-colors duration-300 flex items-center justify-center gap-2 col-span-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                </svg>
                                <span class="text-sm font-medium">Copier le lien</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function shareOnFacebook() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
        }

        function shareOnTwitter() {
            const text = encodeURIComponent("Découvrez cet événement écologique: {{ $event->title }}");
            const url = encodeURIComponent(window.location.href);
            window.open(`https://twitter.com/intent/tweet?text=${text}&url=${url}`, '_blank');
        }

        function copyEventLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                // Vous pouvez ajouter un toast de confirmation ici
                alert('Lien copié dans le presse-papier !');
            });
        }

        // Animation du pourcentage de remplissage
        document.addEventListener('DOMContentLoaded', function() {
            const progressBar = document.querySelector('.bg-gradient-to-r');
            if (progressBar) {
                // L'animation est déjà gérée par les classes Tailwind
            }
        });
    </script>

    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
        }
        
        .prose {
            line-height: 1.75;
        }
        
        .prose p {
            margin-bottom: 1.25em;
        }
    </style>
</x-events-layout>