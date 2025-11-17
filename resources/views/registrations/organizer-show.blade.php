<x-registrations-layout>
    <div class="min-h-screen py-12 bg-gradient-to-br from-logo-green/5 to-logo-teal/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header amélioré -->
            <div class="glass-card rounded-3xl p-8 mb-8 relative overflow-hidden">
                <!-- Background gradient -->
                <div class="absolute inset-0 bg-gradient-to-r from-logo-green/10 to-logo-teal/10"></div>
                <div class="relative z-10">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('registrations.index') }}" 
                               class="group p-3 rounded-2xl glass-card hover:bg-logo-green/20 transition-all duration-300 hover:scale-105">
                                <svg class="w-5 h-5 text-logo-teal group-hover:text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                            </a>
                            <div>
                                <div class="flex items-center gap-3 mb-2">
                                    <h1 class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                                        Inscription de {{ $registration->user->name }}
                                    </h1>
                                    <!-- Badge Statut amélioré -->
                                    <span class="px-3 py-1 text-sm rounded-full font-medium backdrop-blur-sm border
                                        @if($registration->status === 'confirmed') bg-logo-green/20 text-logo-green border-logo-green/30
                                        @elseif($registration->status === 'pending') bg-yellow-500/20 text-yellow-600 border-yellow-500/30
                                        @elseif($registration->status === 'cancelled') bg-red-500/20 text-red-600 border-red-500/30
                                        @elseif($registration->status === 'checked_in') bg-blue-500/20 text-blue-600 border-blue-500/30
                                        @else bg-gray-500/20 text-gray-600 border-gray-500/30 @endif">
                                        {{ ucfirst($registration->status) }}
                                    </span>
                                </div>
                                <p class="text-logo-forest/70 text-lg">Détails complets de l'inscription et suivi</p>
                            </div>
                        </div>
                        
                        <!-- Actions Header -->
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('attendances.show', $registration) }}" 
                               class="px-6 py-3 bg-gradient-to-r from-logo-teal to-logo-green text-white rounded-xl font-medium hover:shadow-lg hover:shadow-logo-teal/30 transition-all duration-300 hover:scale-105 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                Voir présence
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenu principal -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Colonne principale -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Carte Informations Participant -->
                    <div class="glass-card rounded-2xl p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-2 h-8 bg-gradient-to-b from-logo-green to-logo-teal rounded-full"></div>
                            <h2 class="text-2xl font-bold text-logo-forest">Informations du Participant</h2>
                        </div>
                        
                        <div class="flex items-start gap-6 p-6 rounded-2xl bg-white/50 border-l-4 border-logo-green">
                            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-logo-teal to-logo-dark-teal flex items-center justify-center text-white text-2xl font-bold">
                                {{ strtoupper(substr($registration->user->name, 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-logo-forest mb-2">{{ $registration->user->name }}</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="flex items-center gap-3 text-logo-forest/70">
                                        <svg class="w-5 h-5 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        <span>{{ $registration->user->email }}</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-logo-forest/70">
                                        <svg class="w-5 h-5 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>Inscrit le {{ $registration->registration_date->format('d/m/Y à H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Carte Informations Événement -->
                    <div class="glass-card rounded-2xl p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-2 h-8 bg-gradient-to-b from-logo-teal to-logo-dark-teal rounded-full"></div>
                            <h2 class="text-2xl font-bold text-logo-forest">Informations de l'Événement</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Colonne gauche -->
                            <div class="space-y-4">
                                <div class="flex items-start gap-4 p-4 rounded-xl bg-logo-green/5 hover:bg-logo-green/10 transition-colors duration-300">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-logo-green to-logo-teal flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-logo-forest mb-1">Date et heure</p>
                                        <p class="text-logo-forest/70">{{ $registration->event->date->format('l d F Y') }}</p>
                                        <p class="text-logo-forest/60 text-sm">{{ $registration->event->date->format('H:i') }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4 p-4 rounded-xl bg-logo-teal/5 hover:bg-logo-teal/10 transition-colors duration-300">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-logo-teal to-logo-dark-teal flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-logo-forest mb-1">Lieu</p>
                                        <p class="text-logo-forest/70">{{ $registration->event->location }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Colonne droite -->
                            <div class="space-y-4">
                                <div class="flex items-start gap-4 p-4 rounded-xl bg-logo-lime/5 hover:bg-logo-lime/10 transition-colors duration-300">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-logo-lime to-logo-green flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-logo-forest mb-1">Statut Événement</p>
                                        <p class="text-logo-forest/70 capitalize">{{ $registration->event->status }}</p>
                                    </div>
                                </div>

                                <a href="{{ route('events.show', $registration->event) }}" 
                                   class="flex items-start gap-4 p-4 rounded-xl bg-logo-dark-teal/5 hover:bg-logo-dark-teal/10 transition-colors duration-300 group">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-logo-dark-teal to-logo-forest flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-logo-forest mb-1 group-hover:text-logo-teal">Voir l'événement</p>
                                        <p class="text-logo-forest/60 text-sm">{{ $registration->event->title }}</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Carte Notes -->
                    @if($registration->notes)
                    <div class="glass-card rounded-2xl p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-2 h-8 bg-gradient-to-b from-logo-purple to-logo-teal rounded-full"></div>
                            <h2 class="text-2xl font-bold text-logo-forest">Notes d'Inscription</h2>
                        </div>
                        <div class="p-6 rounded-2xl bg-white/50 border-l-4 border-logo-purple">
                            <p class="text-logo-forest/80 leading-relaxed whitespace-pre-line">{{ $registration->notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar améliorée -->
                <div class="space-y-8">
                    <!-- Carte Statut Inscription -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Statut de l'Inscription
                        </h3>
                        <div class="space-y-6">
                            <div class="text-center p-4 rounded-2xl bg-white/50">
                                <div class="text-sm text-logo-forest/70 mb-2">Statut Inscription</div>
                                <span class="inline-flex items-center px-4 py-2 rounded-full text-base font-medium
                                    @if($registration->status === 'confirmed') bg-green-100 text-green-800
                                    @elseif($registration->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($registration->status === 'checked_in') bg-blue-100 text-blue-800
                                    @elseif($registration->status === 'cancelled') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($registration->status) }}
                                </span>
                            </div>
                            
                            <div class="text-center p-4 rounded-2xl bg-white/50">
                                <div class="text-sm text-logo-forest/70 mb-2">Statut Paiement</div>
                                <span class="inline-flex items-center px-4 py-2 rounded-full text-base font-medium
                                    @if($registration->payment_status === 'paid') bg-green-100 text-green-800
                                    @elseif($registration->payment_status === 'unpaid') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($registration->payment_status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Carte Timeline -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Historique
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 rounded-xl bg-white/50">
                                <span class="text-logo-forest/70 text-sm">Inscription créée</span>
                                <span class="text-logo-forest font-medium text-sm">{{ $registration->registration_date->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 rounded-xl bg-white/50">
                                <span class="text-logo-forest/70 text-sm">Dernière mise à jour</span>
                                <span class="text-logo-forest font-medium text-sm">{{ $registration->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                            @if($registration->attendance && $registration->attendance->check_in_time)
                            <div class="flex items-center justify-between p-3 rounded-xl bg-white/50">
                                <span class="text-logo-forest/70 text-sm">Check-in</span>
                                <span class="text-logo-forest font-medium text-sm">{{ $registration->attendance->check_in_time->format('d/m/Y H:i') }}</span>
                            </div>
                            @endif
                            @if($registration->attendance && $registration->attendance->check_out_time)
                            <div class="flex items-center justify-between p-3 rounded-xl bg-white/50">
                                <span class="text-logo-forest/70 text-sm">Check-out</span>
                                <span class="text-logo-forest font-medium text-sm">{{ $registration->attendance->check_out_time->format('d/m/Y H:i') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Carte Actions Rapides -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-logo-lime" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Actions Rapides
                        </h3>
                        <div class="space-y-3">
                            @if(!$registration->attendance)
                                @if($registration->status === 'confirmed' && ($registration->payment_status === 'paid' || $registration->payment_status === 'unpaid'))
                                    <form action="{{ route('attendances.check-in', $registration) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-green-100 text-green-700 rounded-xl hover:bg-green-200 transition-colors duration-300 font-medium">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Check-in
                                            @if($registration->payment_status === 'unpaid')
                                                (Auto-pay)
                                            @endif
                                        </button>
                                    </form>
                                @else
                                    <div class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-gray-100 text-gray-500 rounded-xl font-medium cursor-not-allowed"
                                         title="{{ $registration->status !== 'confirmed' ? 'Statut doit être confirmé pour check-in' : 'Paiement non valide pour check-in' }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        @if($registration->status !== 'confirmed')
                                            Statut: {{ ucfirst($registration->status) }}
                                        @else
                                            Paiement: {{ ucfirst($registration->payment_status) }}
                                        @endif
                                    </div>
                                @endif
                            @elseif($registration->attendance && !$registration->attendance->check_out_time)
                                <form action="{{ route('attendances.check-out', $registration) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-blue-100 text-blue-700 rounded-xl hover:bg-blue-200 transition-colors duration-300 font-medium">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        Check-out
                                    </button>
                                </form>
                            @else
                                <div class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-gray-100 text-gray-600 rounded-xl font-medium cursor-default">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Participation terminée
                                </div>
                            @endif
                            
                            @if($registration->status !== 'cancelled' && !$registration->attendance)
                                <form action="{{ route('registrations.update-status', $registration) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir annuler cette inscription ?')"
                                            class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-red-100 text-red-700 rounded-xl hover:bg-red-200 transition-colors duration-300 font-medium">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        Annuler l'inscription
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
        }
    </style>
</x-registrations-layout>