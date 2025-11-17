<x-registrations-layout>
    <div class="min-h-screen py-12 relative overflow-hidden">
        <!-- Added subtle background animations for visual interest -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute w-80 h-80 bg-gradient-to-br from-logo-green/15 to-logo-teal/15 rounded-full blur-3xl animate-float-slow" style="top: 15%; left: -5%;"></div>
            <div class="absolute w-60 h-60 bg-gradient-to-br from-logo-teal/10 to-logo-forest/10 rounded-full blur-2xl animate-float-reverse" style="top: 65%; right: -3%;"></div>
        </div>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Enhanced header with better visual hierarchy and breadcrumb -->
            <div class="text-center mb-12">
                <div class="flex items-center justify-center gap-3 mb-6">
                    <a href="{{ route('registrations.index') }}" class="flex items-center justify-center w-10 h-10 rounded-xl glass-card hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <div class="flex items-center gap-2 px-4 py-2 rounded-full bg-logo-green/10 border border-logo-green/20">
                        <div class="w-2 h-2 rounded-full bg-logo-green animate-pulse"></div>
                        <span class="text-logo-forest/70 text-sm font-medium">Modification en cours</span>
                    </div>
                </div>

                <h1 class="text-4xl font-bold mb-4">
                    <span class="bg-gradient-to-r from-logo-green via-logo-teal to-logo-forest bg-clip-text text-transparent">
                        Modifier l'Inscription
                    </span>
                </h1>
                <p class="text-logo-forest/60 text-lg max-w-xl mx-auto">
                    Mettez à jour les informations du participant et son statut
                </p>
            </div>

            <!-- Formulaire -->
            <form action="{{ route('registrations.update', $registration->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Enhanced Step 1 with better icons and layout -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300 hover:shadow-lg">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-r from-logo-green to-logo-teal text-white font-bold shadow-lg">
                            1
                        </div>
                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-logo-forest">Participant & Événement</h2>
                            <p class="text-logo-forest/50 text-sm">Choisissez le participant et l'événement</p>
                        </div>
                        <svg class="w-6 h-6 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4S14.21 4 12 4 8 5.79 8 8s1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Added icons to input fields for better UX -->
                        <div>
                            <label for="user_id" class="block text-sm font-semibold text-logo-forest mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4S14.21 4 12 4 8 5.79 8 8s1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                                ID Utilisateur *
                            </label>
                            <div class="relative">
                                <input 
                                    type="number" 
                                    name="user_id" 
                                    id="user_id"
                                    value="{{ old('user_id', $registration->user_id) }}"
                                    class="w-full px-4 py-3 pl-11 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                    placeholder="ID du participant"
                                    required
                                >
                                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-logo-forest/40">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                                    </svg>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('user_id')" class="mt-1" />
                        </div>

                        <div>
                            <label for="event_id" class="block text-sm font-semibold text-logo-forest mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                                </svg>
                                ID Événement *
                            </label>
                            <div class="relative">
                                <input 
                                    type="number" 
                                    name="event_id" 
                                    id="event_id"
                                    value="{{ old('event_id', $registration->event_id) }}"
                                    class="w-full px-4 py-3 pl-11 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                    placeholder="ID de l'événement"
                                    required
                                >
                                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-logo-forest/40">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.5 4.5c-1.95 0-4.05.4-5.5 1.5-1.45-1.1-3.55-1.5-5.5-1.5S2.45 4.9 1 6v14.65c0 .25.25.5.5.5.1 0 .15-.05.25-.05C3.1 20.45 5.05 20 6.5 20c1.95 0 4.05.4 5.5 1.5 1.35-.85 3.8-1.5 5.5-1.5 1.65 0 3.35.3 4.75 1.05.1.05.15.05.25.05.25 0 .5-.25.5-.5V6c-1.45-1.1-3.55-1.5-5.5-1.5z"/>
                                    </svg>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('event_id')" class="mt-1" />
                        </div>
                    </div>
                </div>

                <!-- Enhanced Step 2 with improved radio button cards -->
                @php
                    $statuses = [
                        'pending' => ['label' => 'En attente', 'icon' => 'M12 8v4l3 3', 'color' => 'yellow'],
                        'confirmed' => ['label' => 'Confirmé', 'icon' => 'M5 13l4 4L19 7', 'color' => 'green'],
                        'cancelled' => ['label' => 'Annulé', 'icon' => 'M6 18L18 6M6 6l12 12', 'color' => 'red'],
                        'rejected' => ['label' => 'Rejeté', 'icon' => 'M6 18L18 6M6 6l12 12', 'color' => 'gray'],
                        'waitlist' => ['label' => 'Liste d\'attente', 'icon' => 'M12 8v4l3 3', 'color' => 'blue'],
                        'checked_in' => ['label' => 'Présent', 'icon' => 'M5 13l4 4L19 7', 'color' => 'teal'],
                    ];

                    $payments = [
                        'unpaid' => ['label' => 'Non payé', 'icon' => 'M6 18L18 6M6 6l12 12', 'color' => 'red'],
                        'paid' => ['label' => 'Payé', 'icon' => 'M5 13l4 4L19 7', 'color' => 'green'],
                        'refunded' => ['label' => 'Remboursé', 'icon' => 'M12 8v4l3 3', 'color' => 'yellow'],
                    ];
                @endphp

                <div class="glass-card rounded-2xl p-6 transition-all duration-300 hover:shadow-lg">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-r from-logo-forest to-logo-green text-white font-bold shadow-lg">
                            2
                        </div>
                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-logo-forest">Statut de l'inscription</h2>
                            <p class="text-logo-forest/50 text-sm">Choisissez le statut actuel</p>
                        </div>
                        <svg class="w-6 h-6 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($statuses as $value => $status)
                        <label class="cursor-pointer group">
                            <input type="radio" name="status" value="{{ $value }}" class="sr-only peer"
                                {{ old('status', $registration->status) == $value ? 'checked' : '' }}>
                            <div class="p-4 rounded-xl border-2 border-transparent bg-white/50 peer-checked:border-logo-green peer-checked:bg-logo-green/10 peer-checked:shadow-lg transition-all duration-200 hover:bg-white/70 hover:scale-105">
                                <div class="flex flex-col items-center gap-2 text-center">
                                    <div class="w-10 h-10 rounded-full bg-{{ $status['color'] }}-500 flex items-center justify-center text-white shadow-md group-hover:scale-110 transition-transform duration-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $status['icon'] }}"/>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-sm text-logo-forest">{{ $status['label'] }}</span>
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('status')" class="mt-3" />
                </div>

                <!-- Enhanced Step 3 with improved payment status cards -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300 hover:shadow-lg">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-gradient-to-r from-logo-teal to-logo-forest text-white font-bold shadow-lg">
                            3
                        </div>
                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-logo-forest">Statut du paiement</h2>
                            <p class="text-logo-forest/50 text-sm">Indiquez si le participant a payé</p>
                        </div>
                        <svg class="w-6 h-6 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M21 18v1c0 1.1-.9 2-2 2H5c-1.11 0-2-.9-2-2V5c0-1.1.89-2 2-2h14c1.1 0 2 .9 2 2v1h-9c-1.11 0-2 .9-2 2v8c0 1.1.89 2 2 2h9zm-9-2h10V8H12v8zm4-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
                        </svg>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        @foreach($payments as $value => $payment)
                        <label class="cursor-pointer group">
                            <input type="radio" name="payment_status" value="{{ $value }}" class="sr-only peer"
                                {{ old('payment_status', $registration->payment_status) == $value ? 'checked' : '' }}>
                            <div class="p-4 rounded-xl border-2 border-transparent bg-white/50 peer-checked:border-logo-green peer-checked:bg-logo-green/10 peer-checked:shadow-lg transition-all duration-200 hover:bg-white/70 hover:scale-105">
                                <div class="flex flex-col items-center gap-2 text-center">
                                    <div class="w-10 h-10 rounded-full bg-{{ $payment['color'] }}-500 flex items-center justify-center text-white shadow-md group-hover:scale-110 transition-transform duration-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $payment['icon'] }}"/>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-sm text-logo-forest">{{ $payment['label'] }}</span>
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('payment_status')" class="mt-3" />
                </div>

                <!-- Enhanced additional fields with icons and better layout -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300 hover:shadow-lg">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-logo-green to-logo-teal flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-logo-forest">Informations complémentaires</h2>
                    </div>
                    
                    <div class="space-y-5">
                        <div>
                            <label for="registration_date" class="block text-sm font-semibold text-logo-forest mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                                </svg>
                                Date d'inscription
                            </label>
                            <div class="relative">
                                <input 
                                    type="datetime-local" 
                                    name="registration_date" 
                                    id="registration_date"
                                    value="{{ old('registration_date', $registration->registration_date?->format('Y-m-d\TH:i')) }}"
                                    class="w-full px-4 py-3 pl-11 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                >
                                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-logo-forest/40">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-xs text-logo-forest/60 mt-1 ml-1">Date et heure de l'inscription</p>
                            <x-input-error :messages="$errors->get('registration_date')" class="mt-1" />
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-semibold text-logo-forest mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                                </svg>
                                Notes
                            </label>
                            <textarea 
                                name="notes" 
                                id="notes" 
                                rows="4" 
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300 resize-none"
                                placeholder="Ajoutez des notes ou commentaires sur cette inscription..."
                            >{{ old('notes', $registration->notes) }}</textarea>
                            <p class="text-xs text-logo-forest/60 mt-1 ml-1">Informations supplémentaires (optionnel)</p>
                            <x-input-error :messages="$errors->get('notes')" class="mt-1" />
                        </div>
                    </div>
                </div>

                <!-- Enhanced action buttons with better styling -->
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 pt-8">
                    <a href="{{ route('registrations.index') }}" class="flex items-center gap-2 px-6 py-3 rounded-xl bg-white/50 border-2 border-logo-forest/20 text-logo-forest hover:bg-logo-forest/5 hover:border-logo-forest/30 transition-all duration-300 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Annuler
                    </a>

                    <button type="submit" class="flex items-center gap-2 px-8 py-3 rounded-xl bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold hover:shadow-xl hover:shadow-logo-green/30 hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Mettre à jour l'inscription</span>
                    </button>
                </div>
            </form>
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
    </style>
</x-registrations-layout>
