<x-events-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header avec informations selon le rôle -->
            <div class="glass-card rounded-3xl p-8 mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                            @auth
                                @if(auth()->user()->isAdmin())
                                    🛠️ Tous les Événements
                                @elseif(auth()->user()->isOrganizer())
                                    🎯 Mes Événements & Événements Publics
                                @else
                                    🌱 Événements Écologiques
                                @endif
                            @else
                                🌱 Événements Écologiques
                            @endauth
                        </h1>
                        <p class="text-logo-forest/70 mt-2">
                            @auth
                                @if(auth()->user()->isAdmin())
                                    Gestion complète de tous les événements
                                @elseif(auth()->user()->isOrganizer())
                                    Vos événements et les événements publics disponibles
                                @else
                                    Découvrez et participez aux événements écologiques
                                @endif
                            @else
                                Découvrez nos événements écologiques
                            @endauth
                        </p>
                    </div>
                    
                   <!-- Boutons selon le rôle -->
<div class="flex space-x-3">
    @auth
        @if(auth()->user()->isAdmin())
            <!-- Bouton Admin vers panneau d'administration -->
            <x-primary-button>
                <a href="{{ route('admin.events.index') }}" class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Administration
                </a>
            </x-primary-button>
        @endif
        
        @if(auth()->user()->isOrganizer() || auth()->user()->isAdmin())
            <x-primary-button>
                <a href="{{ route('events.create') }}" class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nouvel Événement
                </a>
            </x-primary-button>
            
            <x-secondary-button>
                <a href="{{ route('events.index') }}?my_events=true" class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Mes Événements
                </a>
            </x-secondary-button>
        @endif

        <!-- Bouton pour les participants (Mes Inscriptions) -->
        @if(auth()->user()->isParticipant())
            <x-secondary-button>
                <a href="{{ route('registrations.my-registrations') }}" class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Mes Inscriptions
                </a>
            </x-secondary-button>
        @endif
    @endauth
</div>
                </div>
                
                <!-- Indicateurs pour Admin -->
                @auth
                    @if(auth()->user()->isAdmin())
                    <div class="mt-4 grid grid-cols-4 gap-4">
                        <div class="text-center p-3 rounded-lg bg-logo-green/10 border border-logo-green/20">
                            <div class="text-2xl font-bold text-logo-green">{{ \App\Models\Event::count() }}</div>
                            <div class="text-sm text-logo-forest/70">Total</div>
                        </div>
                        <div class="text-center p-3 rounded-lg bg-blue-500/10 border border-blue-500/20">
                            <div class="text-2xl font-bold text-blue-500">{{ \App\Models\Event::where('status', 'published')->count() }}</div>
                            <div class="text-sm text-logo-forest/70">Publiés</div>
                        </div>
                        <div class="text-center p-3 rounded-lg bg-orange-500/10 border border-orange-500/20">
                            <div class="text-2xl font-bold text-orange-500">{{ \App\Models\Event::where('status', 'pending')->count() }}</div>
                            <div class="text-sm text-logo-forest/70">En Attente</div>
                        </div>
                        <div class="text-center p-3 rounded-lg bg-purple-500/10 border border-purple-500/20">
                            <div class="text-2xl font-bold text-purple-500">{{ \App\Models\Event::where('status', 'cancelled')->count() }}</div>
                            <div class="text-sm text-logo-forest/70">Annulés</div>
                        </div>
                    </div>
                    @endif
                @endauth
            </div>

            <!-- Messages de succès -->
            @if (session('success'))
                <div class="glass-effect rounded-xl p-4 mb-6 border border-logo-green/50">
                    <p class="text-logo-green font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Filtres pour Admin et Organisateur -->
            @auth
                @if(auth()->user()->isAdmin() || auth()->user()->isOrganizer())
                <div class="glass-card rounded-2xl p-6 mb-6">
                    <div class="flex flex-wrap gap-4 items-center">
                        <span class="text-logo-forest font-medium">Filtrer :</span>
                        
                        <a href="{{ route('events.index') }}" 
                           class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-300
                                  {{ !request('status') ? 'bg-logo-green text-white' : 'bg-white/50 text-logo-forest hover:bg-logo-green/10' }}">
                            Tous
                        </a>
                        
                        <a href="{{ route('events.index') }}?status=published" 
                           class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-300
                                  {{ request('status') == 'published' ? 'bg-blue-500 text-white' : 'bg-white/50 text-logo-forest hover:bg-blue-500/10' }}">
                            Publiés
                        </a>
                        
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('events.index') }}?status=pending" 
                           class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-300
                                  {{ request('status') == 'pending' ? 'bg-orange-500 text-white' : 'bg-white/50 text-logo-forest hover:bg-orange-500/10' }}">
                            En Attente
                        </a>
                        @endif
                        
                        <a href="{{ route('events.index') }}?status=cancelled" 
                           class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-300
                                  {{ request('status') == 'cancelled' ? 'bg-red-500 text-white' : 'bg-white/50 text-logo-forest hover:bg-red-500/10' }}">
                            Annulés
                        </a>
                        
                        @if(auth()->user()->isOrganizer() && !auth()->user()->isAdmin())
                        <a href="{{ route('events.index') }}?my_events=true" 
                           class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-300
                                  {{ request('my_events') ? 'bg-logo-teal text-white' : 'bg-white/50 text-logo-forest hover:bg-logo-teal/10' }}">
                            Mes Événements
                        </a>
                        @endif
                    </div>
                </div>
                @endif
            @endauth

            <!-- Events Grid -->
            @if($events->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($events as $event)
                <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 hover:shadow-xl transition-all duration-300 group">
                    <!-- Section Image -->
                    <div class="h-48 bg-cover bg-center relative overflow-hidden">
                        <img src="{{ $event->image_url ?? '/images/event-default.jpg' }}" 
                             alt="{{ $event->title }}" 
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                        
                        <!-- Badge Statut -->
                        <div class="absolute top-4 right-4">
                            <span class="px-3 py-1 text-xs rounded-full font-medium backdrop-blur-sm
                                @if($event->status == 'published') bg-logo-green/90 text-white
                                @elseif($event->status == 'pending') bg-orange-500/90 text-white
                                @elseif($event->status == 'cancelled') bg-red-500/90 text-white
                                @else bg-gray-500/90 text-white @endif">
                                {{ ucfirst($event->status) }}
                            </span>
                        </div>
                        
                        <!-- Badge Propriétaire (Admin seulement) -->
                        @auth
                            @if(auth()->user()->isAdmin())
                            <div class="absolute top-4 left-4">
                                <span class="px-2 py-1 text-xs rounded-full font-medium backdrop-blur-sm bg-black/50 text-white">
                                    {{ $event->user->name }}
                                </span>
                            </div>
                            @endif
                        @endauth
                        
                        <!-- Capacité -->
                        <div class="absolute bottom-4 left-4">
                            <div class="flex items-center text-white text-sm backdrop-blur-sm bg-black/30 px-2 py-1 rounded">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16,4C18.2,4 20,5.8 20,8C20,10.2 18.2,12 16,12C13.8,12 12,10.2 12,8C12,5.8 13.8,4 16,4ZM8,12C10.2,12 12,13.8 12,16C12,18.2 10.2,20 8,20C5.8,20 4,18.2 4,16C4,13.8 5.8,12 8,12Z"/>
                                </svg>
                                {{ $event->capacity }} places
                            </div>
                        </div>
                    </div>
                    
                    <!-- Section Contenu -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-logo-forest mb-3 line-clamp-2">{{ $event->title }}</h3>
                        <p class="text-logo-forest/70 mb-4 text-sm line-clamp-2">{{ $event->description }}</p>
                        
                        <!-- Catégorie -->
                        @if($event->category)
                        <div class="mb-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium" 
                                  style="background-color: {{ $event->category->color }}20; color: {{ $event->category->color }};">
                                {{ $event->category->icon }} {{ $event->category->name }}
                            </span>
                        </div>
                        @endif
                        
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center text-sm text-logo-forest/70">
                                <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19,4H17V3a1,1 0 0,0-1-1H8A1,1 0 0,0 7,3V4H5A3,3 0 0,0 2,7V8H22V7A3,3 0 0,0 19,4M5,20A3,3 0 0,0 8,23H16A3,3 0 0,0 19,20V10H5V20Z"/>
                                </svg>
                                <span class="truncate">{{ $event->date->format('d M Y - H:i') }}</span>
                            </div>
                            <div class="flex items-center text-sm text-logo-forest/70">
                                <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12,11.5A2.5,2.5 0 0,1 9.5,9A2.5,2.5 0 0,1 12,6.5A2.5,2.5 0 0,1 14.5,9A2.5,2.5 0 0,1 12,11.5M12,2A7,7 0 0,0 5,9C5,14.25 12,22 12,22C12,22 19,14.25 19,9A7,7 0 0,0 12,2Z"/>
                                </svg>
                                <span class="truncate">{{ $event->location }}</span>
                            </div>
                        </div>

                        <!-- Actions selon le rôle -->
                        <div class="flex justify-between items-center">
                            <div class="flex space-x-2">
                                @auth
                                    <!-- Boutons Modifier/Supprimer pour propriétaire ou admin -->
                                  <!-- Boutons Modifier/Supprimer/Participants pour propriétaire ou admin -->
@if(auth()->user()->isAdmin() || auth()->id() === $event->user_id)
    <!-- Bouton Modifier -->
    <x-secondary-button class="!px-3 !py-2 hover:bg-logo-green/20 transition-colors duration-300">
        <a href="{{ route('events.edit', $event) }}" class="flex items-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
        </a>
    </x-secondary-button>
    
    <!-- Bouton Participants (seulement si l'événement a des inscrits ou est publié) -->
    <x-secondary-button class="!px-3 !py-2 hover:bg-blue-500/20 transition-colors duration-300">
        <a href="{{ route('events.participants', $event) }}" class="flex items-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </a>
    </x-secondary-button>
    
    <!-- Bouton Supprimer -->
    <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline">
        @csrf
        @method('DELETE')
        <x-secondary-button type="submit" class="!px-3 !py-2 text-red-500 hover:bg-red-500/20 transition-colors duration-300" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ?')">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </x-secondary-button>
    </form>
@endif
                                    
                                    <!-- Boutons Admin pour la modération -->
                                    @if(auth()->user()->isAdmin())
                                        @if($event->status === 'pending')
                                            <!-- Bouton Approuver -->
                                            <form action="{{ route('admin.events.approve', $event) }}" method="POST">
                                                @csrf
                                                <x-primary-button type="submit" class="!px-3 !py-2 bg-green-500 hover:bg-green-600">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                </x-primary-button>
                                            </form>
                                            
                                            <!-- Bouton Rejeter -->
                                            <form action="{{ route('admin.events.reject', $event) }}" method="POST" class="inline">
                                                @csrf
                                                <x-secondary-button type="submit" class="!px-3 !py-2 bg-red-500 hover:bg-red-600 text-white">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </x-secondary-button>
                                            </form>
                                        @endif
                                    @endif
                                @endauth
                            </div>
                            
                            <div class="flex space-x-2">
                                <!-- Bouton Participer pour les participants -->
@auth
    @if(auth()->user()->isParticipant() && $event->status === 'published')
        @php
            $isRegistered = auth()->user()->registrations()->where('event_id', $event->id)->exists();
        @endphp
        
        @if($isRegistered)
            <!-- Bouton déjà inscrit -->
            <button class="px-4 py-2 bg-logo-green text-white rounded-lg flex items-center text-sm cursor-default" disabled>
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Inscrit
            </button>
        @else
            <!-- Bouton participer -->
            <!-- Bouton Participer pour les participants -->
@auth
    @if(auth()->user()->isParticipant() && $event->status === 'published')
        @php
            $isRegistered = auth()->user()->registrations()->where('event_id', $event->id)->exists();
        @endphp
        
        @if($isRegistered)
            <!-- Bouton déjà inscrit -->
            <button class="px-4 py-2 bg-logo-green text-white rounded-lg flex items-center text-sm cursor-default" disabled>
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Inscrit
            </button>
      @else
    <!-- Bouton participer qui ouvre le modal -->
    <button type="button" 
            onclick="openRegistrationModal({{ $event->id }}, `{{ addslashes($event->title) }}`)"
            class="px-4 py-2 bg-logo-teal hover:bg-logo-teal/90 text-white rounded-lg transition-all duration-300 hover:scale-105 flex items-center text-sm">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
        </svg>
        Participer
    </button>
@endif
    @endif
@endauth
        @endif
    @endif
@endauth
                                
                                <!-- Bouton Voir détails -->
                                <x-primary-button class="!px-4 !py-2 text-sm hover:scale-105 transition-transform duration-300">
                                    <a href="{{ route('events.show', $event) }}" class="flex items-center">
                                        <span>Détails</span>
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </x-primary-button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8 glass-card rounded-2xl p-6">
                <div class="flex justify-between items-center">
                    <p class="text-logo-forest/70">
                        Affichage de {{ $events->firstItem() }} à {{ $events->lastItem() }} sur {{ $events->total() }} événements
                    </p>
                    <div class="flex space-x-2">
                        @if($events->onFirstPage())
                            <x-secondary-button class="!px-4 !py-2 opacity-50" disabled>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    Précédent
                                </span>
                            </x-secondary-button>
                        @else
                            <x-secondary-button class="!px-4 !py-2">
                                <a href="{{ $events->previousPageUrl() }}" class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    Précédent
                                </a>
                            </x-secondary-button>
                        @endif

                        @if($events->hasMorePages())
                            <x-primary-button class="!px-4 !py-2">
                                <a href="{{ $events->nextPageUrl() }}" class="flex items-center">
                                    Suivant
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </x-primary-button>
                        @else
                            <x-primary-button class="!px-4 !py-2 opacity-50" disabled>
                                <span class="flex items-center">
                                    Suivant
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </span>
                            </x-primary-button>
                        @endif
                    </div>
                </div>
            </div>
            @else
            <!-- Aucun événement -->
            <div class="glass-card rounded-2xl p-12 text-center">
                <svg class="w-16 h-16 text-logo-forest/40 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h3 class="text-xl font-bold text-logo-forest mb-2">
                    @auth
                        @if(auth()->user()->isAdmin())
                            Aucun événement dans le système
                        @else
                            Aucun événement disponible
                        @endif
                    @else
                        Aucun événement disponible
                    @endauth
                </h3>
                <p class="text-logo-forest/70 mb-6">
                    @auth
                        @if(auth()->user()->isOrganizer())
                            Créez votre premier événement ou attendez que d'autres organisateurs publient des événements.
                        @else
                            Aucun événement n'est disponible pour le moment.
                        @endif
                    @else
                        Aucun événement n'est disponible pour le moment.
                    @endauth
                </p>
                @auth
                    @if(auth()->user()->isOrganizer() || auth()->user()->isAdmin())
                        <x-primary-button>
                            <a href="{{ route('events.create') }}" class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Créer mon premier événement
                            </a>
                        </x-primary-button>
                    @endif
                @endauth
            </div>
            @endif
        </div>
    </div>

<!-- Registration Modal -->
<div id="registrationModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full md:w-1/2 max-w-full transform scale-95 opacity-0 transition-all duration-300 shadow-2xl" id="registrationModalContent">
        <!-- Modal Header with gradient -->
        <div class="bg-gradient-to-r from-logo-green/10 to-logo-teal/10 rounded-t-3xl p-6 border-b border-white/20">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                        S'inscrire
                    </h3>
                    <p class="text-logo-forest/70 text-sm mt-1">Rejoignez cet événement écologique</p>
                </div>
                <button type="button" onclick="closeRegistrationModal()" 
                        class="text-logo-forest/60 hover:text-logo-forest hover:bg-white/20 p-2 rounded-xl transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="p-6">
            <!-- Event Info Card -->
            <div class="glass-effect rounded-2xl p-4 mb-6 border border-logo-green/30">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-logo-green to-logo-teal rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 id="modalEventTitle" class="font-bold text-logo-forest text-lg leading-tight"></h4>
                        <p class="text-logo-forest/60 text-sm mt-1">Prêt à participer à cette aventure écologique ?</p>
                    </div>
                </div>
            </div>

            <!-- Registration Form -->
            <form id="registrationForm" action="{{ route('registrations.store') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="event_id" id="modalEventId">

                <!-- Notes (only field shown to user) -->
                <div>
                    <label class="block text-sm font-semibold text-logo-forest mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Notes (optionnel)
                    </label>
                    <textarea name="notes" rows="3" 
                              class="w-full px-4 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/50 focus:border-logo-green/30 transition-all duration-300 resize-none bg-white/50"
                              placeholder="Partagez vos attentes, questions ou besoins spécifiques..."></textarea>
                    <p class="text-xs text-logo-forest/50 mt-2 flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Vos informations d'inscription seront automatiquement enregistrées
                    </p>
                </div>

                <!-- Info about automatic fields -->
                <div class="bg-logo-forest/5 rounded-2xl p-4 border border-logo-forest/10">
                    <h4 class="text-sm font-semibold text-logo-forest mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Informations automatiques
                    </h4>
                    <ul class="text-xs text-logo-forest/60 space-y-1">
                        <li class="flex items-center">
                            <svg class="w-3 h-3 mr-2 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Statut : <span class="font-medium text-logo-forest">En attente</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-3 h-3 mr-2 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Paiement : <span class="font-medium text-logo-forest">Non payé</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-3 h-3 mr-2 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Date d'inscription : <span class="font-medium text-logo-forest">Maintenant</span>
                        </li>
                    </ul>
                </div>

                <!-- Modal Actions -->
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeRegistrationModal()" 
                            class="flex-1 px-6 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest font-semibold hover:bg-logo-forest/5 hover:border-logo-forest/20 hover:scale-105 transition-all duration-300 flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Annuler
                    </button>
                    <button type="submit" 
                            class="flex-1 px-6 py-3 rounded-2xl bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold hover:shadow-lg hover:shadow-logo-green/30 hover:scale-105 transition-all duration-300 flex items-center justify-center group">
                        <svg class="w-4 h-4 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Confirmer l'inscription
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentEventId = null;

function openRegistrationModal(eventId, eventTitle) {
    console.log('Opening modal for event:', eventId, eventTitle);
    currentEventId = eventId;
    
    // Set event info in modal
    document.getElementById('modalEventTitle').textContent = eventTitle;
    document.getElementById('modalEventId').value = eventId;
    
    // Show modal with animation
    const modal = document.getElementById('registrationModal');
    const content = document.getElementById('registrationModalContent');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeRegistrationModal() {
    const modal = document.getElementById('registrationModal');
    const content = document.getElementById('registrationModalContent');
    
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        currentEventId = null;
        
        // Reset form
        document.getElementById('registrationForm').reset();
    }, 300);
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeRegistrationModal();
    }
});

// Close modal on backdrop click
document.getElementById('registrationModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRegistrationModal();
    }
});

// Handle form submission with feedback
document.getElementById('registrationForm').addEventListener('submit', function(e) {
    console.log('Form submitted');
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    
    submitButton.disabled = true;
    submitButton.innerHTML = `
        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        Inscription...
    `;
    
    // The form will submit normally via POST
});

// Add this to debug the "Participer" button
document.addEventListener('DOMContentLoaded', function() {
    // Check if any "Participer" buttons exist
    const participerButtons = document.querySelectorAll('button[onclick*="openRegistrationModal"]');
    console.log('Found Participer buttons:', participerButtons.length);
    
    participerButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            console.log('Participer button clicked', this);
        });
    });
});
</script>


</x-events-layout>