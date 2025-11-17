<x-registrations-layout>
    <div class="min-h-screen py-12 relative overflow-hidden">
        <!-- Background -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute w-80 h-80 bg-gradient-to-br from-logo-green/15 to-logo-teal/15 rounded-full blur-3xl animate-float-slow" style="top: 15%; left: -5%;"></div>
            <div class="absolute w-60 h-60 bg-gradient-to-br from-logo-teal/10 to-logo-forest/10 rounded-full blur-2xl animate-float-reverse" style="top: 65%; right: -3%;"></div>
        </div>

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <!-- Header -->
            <div class="glass-card rounded-3xl p-8 mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                            ✏️ Modifier l'Inscription
                        </h1>
                        <p class="text-logo-forest/70 mt-2">
                            Modifier les détails de l'inscription de {{ $registration->user->name }}
                        </p>
                    </div>
                    <a href="{{ route('registrations.index') }}" 
                       class="flex items-center gap-2 px-6 py-3 bg-logo-forest/10 text-logo-forest rounded-xl hover:bg-logo-forest/20 transition font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Retour aux inscriptions
                    </a>
                </div>
            </div>

            <!-- Registration Details Card -->
            <div class="glass-card rounded-2xl p-6 mb-6">
                <h3 class="text-lg font-semibold text-logo-forest mb-4">Détails de l'inscription</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-logo-teal to-logo-dark-teal flex items-center justify-center text-white text-lg font-medium">
                                {{ strtoupper(substr($registration->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-bold text-logo-forest">{{ $registration->user->name }}</div>
                                <div class="text-sm text-logo-forest/60">{{ $registration->user->email }}</div>
                            </div>
                        </div>
                        
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-logo-forest/70">Date d'inscription:</span>
                                <span class="font-medium text-logo-forest">{{ $registration->registration_date->format('d M Y - H:i') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-logo-forest/70">Dernière mise à jour:</span>
                                <span class="font-medium text-logo-forest">{{ $registration->updated_at->format('d M Y - H:i') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="mb-4">
                            <h4 class="font-semibold text-logo-forest mb-2">Événement</h4>
                            <a href="{{ route('events.show', $registration->event) }}" 
                               class="text-logo-teal hover:text-logo-green transition-colors font-medium">
                                {{ $registration->event->title }}
                            </a>
                            <div class="text-sm text-logo-forest/60 mt-1">
                                {{ $registration->event->date->format('d M Y - H:i') }} • {{ $registration->event->location }}
                            </div>
                        </div>
                        
                        <div class="flex gap-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @if($registration->status === 'confirmed') bg-green-100 text-green-800
                                @elseif($registration->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($registration->status === 'checked_in') bg-blue-100 text-blue-800
                                @elseif($registration->status === 'cancelled') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($registration->status) }}
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @if($registration->payment_status === 'paid') bg-green-100 text-green-800
                                @elseif($registration->payment_status === 'unpaid') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($registration->payment_status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="glass-card rounded-2xl p-6">
                <form action="{{ route('registrations.update', $registration) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-semibold text-logo-forest mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Statut de l'inscription
                            </label>
                            <select name="status" required 
                                    class="w-full px-4 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/50 focus:border-logo-green/30 transition-all duration-300 bg-white/50">
                                <option value="pending" {{ $registration->status === 'pending' ? 'selected' : '' }}>⏳ En attente</option>
                                <option value="confirmed" {{ $registration->status === 'confirmed' ? 'selected' : '' }}>✅ Confirmé</option>
                                <option value="checked_in" {{ $registration->status === 'checked_in' ? 'selected' : '' }}>🎫 Check-in</option>
                                <option value="cancelled" {{ $registration->status === 'cancelled' ? 'selected' : '' }}>❌ Annulé</option>
                                <option value="waitlist" {{ $registration->status === 'waitlist' ? 'selected' : '' }}>📋 Liste d'attente</option>
                            </select>
                        </div>

                        <!-- Payment Status -->
                        <div>
                            <label class="block text-sm font-semibold text-logo-forest mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                                Statut du paiement
                            </label>
                            <select name="payment_status" required 
                                    class="w-full px-4 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/50 focus:border-logo-green/30 transition-all duration-300 bg-white/50">
                                <option value="unpaid" {{ $registration->payment_status === 'unpaid' ? 'selected' : '' }}>💳 Non payé</option>
                                <option value="paid" {{ $registration->payment_status === 'paid' ? 'selected' : '' }}>💰 Payé</option>
                                <option value="refunded" {{ $registration->payment_status === 'refunded' ? 'selected' : '' }}>🔄 Remboursé</option>
                            </select>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-logo-forest mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-2 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Notes
                        </label>

                        <div role="textbox" aria-readonly="true" title="Les notes ne sont pas modifiables"
                             class="w-full px-4 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest placeholder-logo-forest/40 transition-all duration-300 bg-white/50  cursor-default">
                            {{ $registration->notes ?? 'Aucune note' }}
                        </div>
                    </div>

                    <!-- Attendance Information -->
                    @if($registration->attendance)
                    <div class="bg-logo-forest/5 rounded-2xl p-4 mb-6 border border-logo-forest/10">
                        <h4 class="font-semibold text-logo-forest mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-2 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Informations de présence
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-logo-forest/70">Check-in:</span>
                                <span class="font-medium text-logo-forest ml-2">
                                    {{ $registration->attendance->check_in_time ? $registration->attendance->check_in_time->format('d M Y - H:i') : 'Non défini' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-logo-forest/70">Check-out:</span>
                                <span class="font-medium text-logo-forest ml-2">
                                    {{ $registration->attendance->check_out_time ? $registration->attendance->check_out_time->format('d M Y - H:i') : 'Non défini' }}
                                </span>
                            </div>
                            @if($registration->attendance->feedback_rating)
                            <div class="md:col-span-2">
                                <span class="text-logo-forest/70">Feedback:</span>
                                <div class="flex items-center gap-1 mt-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $registration->attendance->feedback_rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                        </svg>
                                    @endfor
                                </div>
                                @if($registration->attendance->feedback_comment)
                                <p class="text-logo-forest/70 text-sm mt-1">{{ $registration->attendance->feedback_comment }}</p>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Form Actions -->
                    <div class="flex gap-3 pt-4 border-t border-logo-forest/10">
                        <a href="{{ route('registrations.index') }}" 
                           class="flex-1 px-6 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest font-semibold hover:bg-logo-forest/5 hover:border-logo-forest/20 hover:scale-105 transition-all duration-300 flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Annuler
                        </a>
                        <button type="submit" 
                                class="flex-1 px-6 py-3 rounded-2xl bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold hover:shadow-lg hover:shadow-logo-green/30 hover:scale-105 transition-all duration-300 flex items-center justify-center group">
                            <svg class="w-4 h-4 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>

                <!-- Quick Actions -->
                <div class="mt-6 pt-6 border-t border-logo-forest/10">
                    <h4 class="font-semibold text-logo-forest mb-3">Actions rapides</h4>
                    <div class="flex flex-wrap gap-2">
                       {{-- In organizer-edit.blade.php - update the quick actions section --}}
{{-- In organizer-edit.blade.php - update the quick actions section --}}
<!-- Quick Actions -->
<div class="mt-6 pt-6 border-t border-logo-forest/10">
    <h4 class="font-semibold text-logo-forest mb-3">Actions rapides</h4>
    <div class="flex flex-wrap gap-2">
        @if(!$registration->attendance)
            @if($registration->status === 'confirmed' && ($registration->payment_status === 'paid' || $registration->payment_status === 'unpaid'))
                <form action="{{ route('attendances.check-in', $registration) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            class="flex items-center gap-2 px-4 py-2 bg-green-100 text-green-700 rounded-xl hover:bg-green-200 transition-colors text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Check-in maintenant
                        @if($registration->payment_status === 'unpaid')
                            (Paiement automatique)
                        @endif
                    </button>
                </form>
            @else
                <span class="flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-500 rounded-xl text-sm cursor-not-allowed"
                      title="Impossible de check-in - statut doit être confirmé">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Check-in maintenant
                </span>
            @endif
        @elseif($registration->attendance && !$registration->attendance->check_out_time)
            <form action="{{ route('attendances.check-out', $registration) }}" method="POST" class="inline">
                @csrf
                <button type="submit" 
                        class="flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-xl hover:bg-blue-200 transition-colors text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Check-out maintenant
                </button>
            </form>
        @else
            {{-- Already checked out state --}}
            <span class="flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-600 rounded-xl text-sm cursor-default">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Déjà sorti
            </span>
        @endif
        
        @if($registration->status !== 'cancelled')
            <form action="{{ route('registrations.update-status', $registration) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="status" value="cancelled">
                <button type="submit" 
                        onclick="return confirm('Êtes-vous sûr de vouloir annuler cette inscription ?')"
                        class="flex items-center gap-2 px-4 py-2 bg-red-100 text-red-700 rounded-xl hover:bg-red-200 transition-colors text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

    <style>
        @keyframes float-slow {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            50% { transform: translateY(-15px) translateX(10px); }
        }
        @keyframes float-reverse {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            50% { transform: translateY(15px) translateX(-10px); }
        }
        .animate-float-slow { animation: float-slow 25s ease-in-out infinite; }
        .animate-float-reverse { animation: float-reverse 20s ease-in-out infinite; }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</x-registrations-layout>