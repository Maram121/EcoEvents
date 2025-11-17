<x-events-layout :showFloatingOrbs="true">
    @php
        // Données réelles de l'utilisateur connecté
        $user = auth()->user();
        $userEventsCount = $user->events()->count();
        $userRegistrationsCount = $user->registrations()->where('status', 'confirmed')->count();
        
        // Calcul des points écologiques (exemple: 20 points par événement participé)
        $ecoPoints = $userRegistrationsCount * 20;
        
        // Calcul des déchets collectés (exemple: 1.5kg par événement de nettoyage)
        $cleaningEvents = $user->registrations()
            ->whereHas('event', function($query) {
                $query->where('category_id', 1); // ID de la catégorie "Nettoyage"
            })
            ->where('status', 'confirmed')
            ->count();
        $wasteCollected = $cleaningEvents * 1.5;
        
        // Événements à venir réels
        $upcomingEvents = \App\Models\Event::where('status', 'published')
            ->where('date', '>', now())
            ->with(['category', 'registrations'])
            ->orderBy('date')
            ->take(3)
            ->get();
            
        // Statistiques globales
        $totalEvents = \App\Models\Event::where('status', 'published')->count();
        $totalParticipants = \App\Models\Registration::where('status', 'confirmed')->count();
        $activeUsers = \App\Models\User::whereHas('registrations')->count();
    @endphp

    <!-- Section de bienvenue personnalisée -->
    <section class="relative py-16 px-4 md:px-8 mt-16">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="md:w-1/2 animate-slide-in-left">
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                        Bonjour, <span class="text-logo-green">{{ $user->name }}!</span>
                    </h1>
                    <p class="text-lg text-gray-600 mb-6">
                        Bienvenue sur EcoEvents. Continuez à faire la différence pour notre planète !
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('events.index') }}" class="bg-logo-green hover:bg-logo-forest text-white px-6 py-3 rounded-full font-medium transition-all duration-300 transform hover:scale-105 shadow-lg flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Explorer les événements
                        </a>
                        @if(auth()->user()->isOrganizer() || auth()->user()->isAdmin())
                        <a href="{{ route('events.create') }}" class="border-2 border-logo-teal text-logo-teal hover:bg-logo-teal hover:text-white px-6 py-3 rounded-full font-medium transition-all duration-300 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Créer un événement
                        </a>
                        @endif
                    </div>
                </div>
                <div class="md:w-1/2 animate-slide-in-right">
                    <div class="relative">
                        <div class="glass-card rounded-2xl p-6 shadow-xl">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-logo-green to-logo-teal flex items-center justify-center text-white font-bold mr-4">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800">{{ $user->name }}</h3>
                                    <p class="text-gray-600 text-sm">
                                        @if($user->isAdmin())
                                            Administrateur
                                        @elseif($user->isOrganizer())
                                            Organisateur
                                        @else
                                            Participant
                                        @endif
                                        • Membre depuis {{ $user->created_at->format('Y') }}
                                    </p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div class="bg-glass-green rounded-lg p-3 text-center">
                                    <p class="text-2xl font-bold text-logo-green">{{ $userEventsCount }}</p>
                                    <p class="text-sm text-gray-600">Événements créés</p>
                                </div>
                                <div class="bg-glass-teal rounded-lg p-3 text-center">
                                    <p class="text-2xl font-bold text-logo-teal">{{ $userRegistrationsCount }}</p>
                                    <p class="text-sm text-gray-600">Participations</p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="flex justify-between text-sm text-gray-600 mb-1">
                                    <span>Niveau d'engagement</span>
                                    <span>{{ min($userRegistrationsCount * 10, 100) }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-logo-green h-2 rounded-full transition-all duration-1000" 
                                         style="width: {{ min($userRegistrationsCount * 10, 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                        @if($userRegistrationsCount >= 5)
                        <div class="absolute -top-4 -right-4 w-8 h-8 bg-logo-teal rounded-full flex items-center justify-center text-white animate-bounce-gentle">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section des événements à venir -->
    <section class="py-16 px-4 md:px-8 bg-white bg-opacity-50">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 animate-slide-up">Événements à venir</h2>
                <a href="{{ route('events.index') }}" class="text-logo-teal hover:text-logo-dark-teal font-medium flex items-center transition-all duration-300 hover:scale-105">
                    Voir tout
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
            
            @if($upcomingEvents->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($upcomingEvents as $event)
                <div class="event-card bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 animate-scale-in" style="animation-delay: {{ $loop->index * 0.1 }}s">
                    <div class="h-48 bg-cover bg-center relative overflow-hidden" style="background-image: url('{{ $event->image_url }}')">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <span class="absolute top-4 right-4 bg-white text-logo-green px-3 py-1 rounded-full text-sm font-medium">
                            {{ $event->category->name ?? 'Général' }}
                        </span>
                        <div class="absolute bottom-4 left-4 text-white">
                            <p class="text-sm">{{ $event->date->format('l d F') }}</p>
                            <p class="text-xl font-bold">{{ Str::limit($event->title, 30) }}</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-gray-600 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                            </svg>
                            <span class="truncate">{{ $event->location }}</span>
                        </div>
                        <p class="text-gray-600 mb-4 line-clamp-2">{{ $event->description }}</p>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center">
                                @php
                                    $participantsCount = $event->registrations()->where('status', 'confirmed')->count();
                                    $remaining = $event->capacity - $participantsCount;
                                @endphp
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $participantsCount }} participants
                                </div>
                            </div>
                            <a href="{{ route('events.show', $event) }}" class="bg-logo-green hover:bg-logo-forest text-white px-4 py-2 rounded-full text-sm transition-colors duration-300 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Voir
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h3 class="text-xl font-bold text-gray-600 mb-2">Aucun événement à venir</h3>
                <p class="text-gray-500 mb-6">Soyez le premier à créer un événement !</p>
                @if(auth()->user()->isOrganizer() || auth()->user()->isAdmin())
                <a href="{{ route('events.create') }}" class="bg-logo-green hover:bg-logo-forest text-white px-6 py-3 rounded-full font-medium transition-all duration-300 inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Créer un événement
                </a>
                @endif
            </div>
            @endif
        </div>
    </section>

    <!-- Section impact personnel -->
    <section class="py-16 px-4 md:px-8">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center animate-slide-up">Votre impact écologique</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="stats-card bg-white rounded-2xl p-6 shadow-lg text-center animate-fade-in hover:scale-105 transition-transform duration-300" style="animation-delay: 0.1s">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-glass-green flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-logo-green" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $userRegistrationsCount }}</h3>
                    <p class="text-gray-600">Événements participés</p>
                </div>
                
                <div class="stats-card bg-white rounded-2xl p-6 shadow-lg text-center animate-fade-in hover:scale-105 transition-transform duration-300" style="animation-delay: 0.2s">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-glass-teal flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-logo-teal" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $ecoPoints }}</h3>
                    <p class="text-gray-600">Points écologiques</p>
                </div>
                
                <div class="stats-card bg-white rounded-2xl p-6 shadow-lg text-center animate-fade-in hover:scale-105 transition-transform duration-300" style="animation-delay: 0.3s">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-glass-forest flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-logo-forest" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ number_format($wasteCollected, 1) }} kg</h3>
                    <p class="text-gray-600">Déchets collectés</p>
                </div>
                
                <div class="stats-card bg-white rounded-2xl p-6 shadow-lg text-center animate-fade-in hover:scale-105 transition-transform duration-300" style="animation-delay: 0.4s">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-glass-green flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-logo-green" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $activeUsers }}</h3>
                    <p class="text-gray-600">Membres actifs</p>
                </div>
            </div>
            
            @php
                $nextLevel = 10; // Prochain niveau à 10 événements
                $progress = min(($userRegistrationsCount / $nextLevel) * 100, 100);
            @endphp
            <div class="mt-12 bg-gradient-to-r from-logo-green to-logo-teal rounded-2xl p-8 text-white animate-pulse-glow">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="mb-6 md:mb-0 md:w-2/3">
                        <h3 class="text-2xl font-bold mb-2">
                            @if($userRegistrationsCount < 5)
                                Prochain objectif : Niveau Éco-Débutant
                            @elseif($userRegistrationsCount < 10)
                                Prochain objectif : Niveau Éco-Actif
                            @elseif($userRegistrationsCount < 20)
                                Prochain objectif : Niveau Éco-Guide
                            @else
                                Félicitations ! Niveau Éco-Expert
                            @endif
                        </h3>
                        <p class="opacity-90">
                            @if($userRegistrationsCount < 10)
                                Participez à {{ 10 - $userRegistrationsCount }} événement(s) de plus pour débloquer le niveau suivant.
                            @else
                                Vous avez atteint le niveau maximum ! Continuez à inspirer les autres.
                            @endif
                        </p>
                    </div>
                    <div class="relative w-24 h-24">
                        <svg class="w-full h-full" viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="3"/>
                            <path class="progress-ring-circle" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-dasharray="{{ $progress }}, 100"/>
                            <text x="18" y="20.5" text-anchor="middle" fill="#FFFFFF" font-size="8" font-weight="bold">{{ round($progress) }}%</text>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section recommandations -->
    <section class="py-16 px-4 md:px-8 bg-white bg-opacity-50">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-800 mb-4 animate-slide-up">Recommandé pour vous</h2>
            <p class="text-gray-600 mb-12 max-w-2xl">Découvrez des événements qui correspondent à vos centres d'intérêt.</p>
            
            @php
                // Événements recommandés basés sur les catégories favorites de l'utilisateur
                $recommendedEvents = \App\Models\Event::where('status', 'published')
                    ->where('date', '>', now())
                    ->whereHas('category')
                    ->with('category')
                    ->inRandomOrder()
                    ->take(2)
                    ->get();
            @endphp
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($recommendedEvents as $event)
                <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 animate-slide-in-{{ $loop->first ? 'left' : 'right' }}">
                    <div class="flex items-start mb-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-logo-teal to-logo-green flex items-center justify-center text-white mr-4">
                            {{ $event->category->icon ?? '🌱' }}
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">{{ $event->title }}</h3>
                            <p class="text-gray-600 text-sm">Basé sur vos intérêts</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-4 line-clamp-2">{{ Str::limit($event->description, 120) }}</p>
                    <a href="{{ route('events.show', $event) }}" class="text-logo-teal hover:text-logo-dark-teal font-medium text-sm flex items-center transition-colors duration-300">
                        Voir l'événement
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section communauté -->
    <section class="py-16 px-4 md:px-8">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-800 mb-4 animate-slide-up">Communauté active</h2>
            <p class="text-gray-600 mb-12 max-w-2xl">Rencontrez les membres les plus actifs de notre communauté écologique.</p>
            
            @php
                // Utilisateurs les plus actifs
                $activeMembers = \App\Models\User::whereHas('registrations')
                    ->withCount(['registrations' => function($query) {
                        $query->where('status', 'confirmed');
                    }])
                    ->orderBy('registrations_count', 'desc')
                    ->take(3)
                    ->get();
            @endphp
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($activeMembers as $member)
                <div class="bg-white rounded-2xl p-6 shadow-lg text-center hover:shadow-xl transition-all duration-300 animate-fade-in" style="animation-delay: {{ $loop->index * 0.1 }}s">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gradient-to-r from-logo-green to-logo-teal flex items-center justify-center text-white text-xl font-bold">
                        {{ strtoupper(substr($member->name, 0, 2)) }}
                    </div>
                    <h3 class="font-bold text-gray-800 mb-1">{{ $member->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4">{{ $member->registrations_count }} participations</p>
                    <div class="flex justify-center space-x-2 mb-4">
                        <span class="bg-glass-green text-logo-green px-2 py-1 rounded-full text-xs">Actif</span>
                        <span class="bg-glass-teal text-logo-teal px-2 py-1 rounded-full text-xs">Engagé</span>
                    </div>
                    <button class="border border-logo-green text-logo-green hover:bg-logo-green hover:text-white px-4 py-2 rounded-full text-sm w-full transition-colors duration-300">
                        Suivre
                    </button>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-8">
                <a href="#" class="text-logo-teal hover:text-logo-dark-teal font-medium flex items-center justify-center mx-auto transition-colors duration-300">
                    Voir plus de membres
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .progress-ring-circle {
            transition: stroke-dasharray 1s ease-in-out;
        }
    </style>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(auth()->check())
            const userId = {{ $user->id }};

            fetch('http://localhost:5678/webhook-test/recommend-events', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ userId })
            })
            .then(res => res.json())
            .then(data => console.log('Workflow déclenché:', data))
            .catch(err => console.error('Erreur workflow n8n:', err));
        @endif
    });
</script>

</x-events-layout>