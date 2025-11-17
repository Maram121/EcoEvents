<x-registrations-layout>
    <div class="min-h-screen py-12 bg-gradient-to-br from-logo-green/5 to-logo-teal/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header amélioré -->
            <div class="glass-card rounded-3xl p-8 mb-8 relative overflow-hidden">
                <!-- Background gradient -->
                <div class="absolute inset-0 bg-gradient-to-r from-logo-teal/10 to-logo-dark-teal/10"></div>
                <div class="relative z-10">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('attendances.index') }}" 
                               class="group p-3 rounded-2xl glass-card hover:bg-logo-teal/20 transition-all duration-300 hover:scale-105">
                                <svg class="w-5 h-5 text-logo-teal group-hover:text-logo-dark-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                            </a>
                            <div>
                                <div class="flex items-center gap-3 mb-2">
                                    <h1 class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-logo-teal to-logo-dark-teal bg-clip-text text-transparent">
                                        Présence de {{ $registration->user->name }}
                                    </h1>
                                    <!-- Badge Présence amélioré -->
                                    <span class="px-3 py-1 text-sm rounded-full font-medium backdrop-blur-sm border
                                        @if($registration->attendance && $registration->attendance->check_out_time) bg-purple-500/20 text-purple-600 border-purple-500/30
                                        @elseif($registration->attendance) bg-blue-500/20 text-blue-600 border-blue-500/30
                                        @else bg-gray-500/20 text-gray-600 border-gray-500/30 @endif">
                                        @if($registration->attendance && $registration->attendance->check_out_time)
                                            Participation terminée
                                        @elseif($registration->attendance)
                                            Présent
                                        @else
                                            Absent
                                        @endif
                                    </span>
                                </div>
                                <p class="text-logo-forest/70 text-lg">Suivi de présence et feedback</p>
                            </div>
                        </div>
                        
                        <!-- Actions Header -->
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('registrations.show', $registration) }}" 
                               class="px-6 py-3 bg-gradient-to-r from-logo-green to-logo-teal text-white rounded-xl font-medium hover:shadow-lg hover:shadow-logo-green/30 transition-all duration-300 hover:scale-105 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Voir inscription
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenu principal -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Colonne principale -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Carte Statut de Présence -->
                    <div class="glass-card rounded-2xl p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-2 h-8 bg-gradient-to-b from-logo-teal to-logo-dark-teal rounded-full"></div>
                            <h2 class="text-2xl font-bold text-logo-forest">Statut de Présence</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Check-in -->
                            <div class="text-center p-6 rounded-2xl bg-white/50 border-l-4 
                                @if($registration->attendance) border-logo-green @else border-gray-300 @endif">
                                <div class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center
                                    @if($registration->attendance) bg-logo-green/20 text-logo-green @else bg-gray-100 text-gray-400 @endif">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <h3 class="font-semibold text-logo-forest mb-2">Check-in</h3>
                                <p class="text-logo-forest/70 text-sm">
                                    @if($registration->attendance && $registration->attendance->check_in_time)
                                        {{ $registration->attendance->check_in_time->format('d/m/Y à H:i') }}
                                    @else
                                        En attente
                                    @endif
                                </p>
                            </div>

                            <!-- Check-out -->
                            <div class="text-center p-6 rounded-2xl bg-white/50 border-l-4 
                                @if($registration->attendance && $registration->attendance->check_out_time) border-logo-blue @elseif($registration->attendance) border-logo-teal @else border-gray-300 @endif">
                                <div class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center
                                    @if($registration->attendance && $registration->attendance->check_out_time) bg-blue-500/20 text-blue-600
                                    @elseif($registration->attendance) bg-logo-teal/20 text-logo-teal
                                    @else bg-gray-100 text-gray-400 @endif">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                </div>
                                <h3 class="font-semibold text-logo-forest mb-2">Check-out</h3>
                                <p class="text-logo-forest/70 text-sm">
                                    @if($registration->attendance && $registration->attendance->check_out_time)
                                        {{ $registration->attendance->check_out_time->format('d/m/Y à H:i') }}
                                    @elseif($registration->attendance)
                                        En cours
                                    @else
                                        Non disponible
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Durée de présence -->
                        @if($registration->attendance && $registration->attendance->check_in_time && $registration->attendance->check_out_time)
                        <div class="mt-6 p-4 rounded-xl bg-logo-lime/10 border border-logo-lime/20">
                            <div class="flex items-center justify-center gap-3">
                                <svg class="w-6 h-6 text-logo-lime" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-logo-forest font-semibold">
                                    Durée de présence: 
                                    {{ $registration->attendance->check_in_time->diff($registration->attendance->check_out_time)->format('%hh %im') }}
                                </span>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Carte Feedback -->
                    <div class="glass-card rounded-2xl p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-2 h-8 bg-gradient-to-b from-logo-purple to-logo-teal rounded-full"></div>
                            <h2 class="text-2xl font-bold text-logo-forest">Feedback</h2>
                        </div>
                        
                        @if($registration->attendance && $registration->attendance->feedback_rating)
                        <div class="space-y-6">
                            <!-- Note -->
                            <div class="text-center p-6 rounded-2xl bg-white/50">
                                <h3 class="font-semibold text-logo-forest mb-4">Note attribuée</h3>
                                <div class="flex items-center justify-center gap-1 mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-8 h-8 {{ $i <= $registration->attendance->feedback_rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <p class="text-logo-forest/70 font-semibold">({{ $registration->attendance->feedback_rating }}/5)</p>
                            </div>

                            <!-- Commentaire -->
                            @if($registration->attendance->feedback_comment)
                            <div class="p-6 rounded-2xl bg-white/50 border-l-4 border-logo-purple">
                                <h3 class="font-semibold text-logo-forest mb-4">Commentaire</h3>
                                <p class="text-logo-forest/80 leading-relaxed whitespace-pre-line">{{ $registration->attendance->feedback_comment }}</p>
                            </div>
                            @endif
                        </div>
                        @else
                        <div class="text-center p-8 rounded-2xl bg-white/50">
                            <svg class="w-16 h-16 text-logo-forest/40 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <h3 class="text-lg font-semibold text-logo-forest mb-2">Aucun feedback</h3>
                            <p class="text-logo-forest/60">Le participant n'a pas encore laissé de feedback.</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Sidebar améliorée -->
                <div class="space-y-8">
                    <!-- Carte Informations Rapides -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Informations Rapides
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 rounded-xl bg-white/50">
                                <span class="text-logo-forest/70">Participant</span>
                                <span class="font-semibold text-logo-forest">{{ $registration->user->name }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 rounded-xl bg-white/50">
                                <span class="text-logo-forest/70">Événement</span>
                                <span class="font-semibold text-logo-forest text-right">{{ Str::limit($registration->event->title, 20) }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 rounded-xl bg-white/50">
                                <span class="text-logo-forest/70">Date événement</span>
                                <span class="font-semibold text-logo-forest">{{ $registration->event->date->format('d/m/Y') }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 rounded-xl bg-white/50">
                                <span class="text-logo-forest/70">Statut inscription</span>
                                <span class="font-semibold text-logo-forest capitalize">{{ $registration->status }}</span>
                            </div>
                        </div>
                    </div>





                    <!-- Carte Actions de Présence -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-logo-lime" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Gestion de Présence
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
                                        Check-in impossible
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
                        </div>
                    </div>

                    <!-- Carte Statistiques Présence -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            Résumé
                        </h3>
                        <div class="space-y-4">
                            <div class="text-center p-4 rounded-2xl bg-white/50">
                                <div class="text-2xl font-bold text-logo-forest mb-1">
                                    @if($registration->attendance) 1 @else 0 @endif
                                </div>
                                <div class="text-sm text-logo-forest/70">Présence confirmée</div>
                            </div>
                            <div class="text-center p-4 rounded-2xl bg-white/50">
                                <div class="text-2xl font-bold text-logo-forest mb-1">
                                    @if($registration->attendance && $registration->attendance->feedback_rating) 
                                        {{ $registration->attendance->feedback_rating }}/5
                                    @else
                                        -
                                    @endif
                                </div>
                                <div class="text-sm text-logo-forest/70">Note feedback</div>
                            </div>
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


</script>
</x-registrations-layout>