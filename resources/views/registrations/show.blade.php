<x-registrations-layout>
    <div class="min-h-screen py-12 relative overflow-hidden">
        <!-- Added subtle background animations -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute w-80 h-80 bg-gradient-to-br from-logo-green/15 to-logo-teal/15 rounded-full blur-3xl animate-float-slow" style="top: 15%; left: -5%;"></div>
            <div class="absolute w-60 h-60 bg-gradient-to-br from-logo-teal/10 to-logo-forest/10 rounded-full blur-2xl animate-float-reverse" style="top: 65%; right: -3%;"></div>
        </div>

        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <!-- Enhanced header with breadcrumb and better layout -->
            <div class="glass-card rounded-3xl p-8 mb-8">
                <div class="flex items-start justify-between gap-6">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-4">
                            <a href="{{ route('registrations.index') }}" class="flex items-center justify-center w-10 h-10 rounded-xl glass-card hover:scale-105 transition-all duration-300">
                                <svg class="w-5 h-5 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                            </a>
                            <div class="flex items-center gap-2 text-sm text-logo-forest/60">
                                <span>Inscriptions</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                <span class="text-logo-forest font-medium">Inscription #{{ $registration->id }}</span>
                            </div>
                        </div>
                        
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent mb-2">
                            Détails de l'Inscription
                        </h1>
                        <p class="text-logo-forest/70">Informations complètes sur la participation</p>
                    </div>
                    
                    <!-- Added quick status indicator -->
                    @php
    $statusConfig = [
        'pending' => ['label' => 'En attente', 'color' => 'yellow', 'icon' => 'M12 8v4l3 3'],
        'confirmed' => ['label' => 'Confirmé', 'color' => 'green', 'icon' => 'M5 13l4 4L19 7'],
        'cancelled' => ['label' => 'Annulé', 'color' => 'red', 'icon' => 'M6 18L18 6M6 6l12 12'],
        'rejected' => ['label' => 'Rejeté', 'color' => 'gray', 'icon' => 'M6 18L18 6M6 6l12 12'],
        'waitlist' => ['label' => 'File d\'attente', 'color' => 'blue', 'icon' => 'M12 8v4l3 3'],
    ];
    $currentStatus = $statusConfig[$registration->status] ?? $statusConfig['pending'];
@endphp
                    
                    <div class="shrink-0">
                        <div class="px-4 mt-5 mb-5 py-2 rounded-xl bg-{{ $currentStatus['color'] }}-100 border border-{{ $currentStatus['color'] }}-200">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-{{ $currentStatus['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $currentStatus['icon'] }}"/>
                                </svg>
                                <span class="font-semibold text-{{ $currentStatus['color'] }}-700">{{ $currentStatus['label'] }}</span>
                            </div>

                            
                        </div>
                       @if($registration->attendance)
    <a href="{{ route('my-attendance') }}#attendance-{{ $registration->id }}" 
       class="flex items-center gap-2 px-4 py-2 bg-logo-teal text-white rounded-xl hover:bg-logo-teal/80 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        Voir présence
    </a>
@endif
                    </div>
                </div>
            </div>

            <!-- Improved grid layout with better visual hierarchy -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Enhanced participant and event info card -->
                     
                  <!-- Enhanced participant and event info card - Visual Version -->
<div class="glass-card rounded-2xl p-6">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-logo-green to-logo-teal flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 12c2.21 0 4-1.79 4-4S14.21 4 12 4 8 5.79 8 8s1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-logo-forest">Participant & Événement</h2>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Participant Card -->
        <div class="p-4 rounded-xl bg-gradient-to-br from-logo-green/10 to-logo-teal/10 border border-logo-green/20">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-logo-green to-logo-teal flex items-center justify-center text-white font-semibold text-lg">
                    {{ strtoupper(substr($registration->user->name, 0, 2)) }}
                </div>
                <div>
                    <h3 class="font-bold text-logo-forest text-lg">{{ $registration->user->name }}</h3>
                    <p class="text-sm text-logo-forest/70">ID: #{{ $registration->user_id }}</p>
                </div>
            </div>
            <div class="space-y-1 text-sm">
                <div class="flex items-center gap-2 text-logo-forest/70">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                    </svg>
                    <span>{{ $registration->user->email }}</span>
                </div>
            </div>
        </div>
        
        <!-- Event Card -->
        <div class="p-4 rounded-xl bg-gradient-to-br from-logo-teal/10 to-logo-forest/10 border border-logo-teal/20">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-logo-teal to-logo-forest flex items-center justify-center text-white">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.5 4.5c-1.95 0-4.05.4-5.5 1.5-1.45-1.1-3.55-1.5-5.5-1.5S2.45 4.9 1 6v14.65c0 .25.25.5.5.5.1 0 .15-.05.25-.05C3.1 20.45 5.05 20 6.5 20c1.95 0 4.05.4 5.5 1.5 1.35-.85 3.8-1.5 5.5-1.5 1.65 0 3.35.3 4.75 1.05.1.05.15.05.25.05.25 0 .5-.25.5-.5V6c-1.45-1.1-3.55-1.5-5.5-1.5z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-logo-forest text-lg">{{ $registration->event->title }}</h3>
                    <p class="text-sm text-logo-forest/70">ID: #{{ $registration->event_id }}</p>
                </div>
            </div>
            <div class="space-y-1 text-sm">
                <div class="flex items-center gap-2 text-logo-forest/70">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
                    </svg>
                    <span>{{ $registration->event->location }}</span>
                </div>
                <div class="flex items-center gap-2 text-logo-forest/70">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                    </svg>
                    <span>{{ $registration->event->date->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Registration Info -->
        <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-white/40 border border-logo-forest/10">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-4 h-4 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                    </svg>
                    <span class="text-xs font-medium text-logo-forest/60">Date d'inscription</span>
                </div>
                <p class="text-sm font-semibold text-logo-forest">
                    {{ $registration->registration_date?->format('d M Y') ?? 'Non définie' }}
                </p>
                <p class="text-xs text-logo-forest/60 mt-1">
                    {{ $registration->registration_date?->format('H:i') ?? '-' }}
                </p>
            </div>
            
            <div class="p-4 rounded-xl bg-white/40 border border-logo-forest/10">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-4 h-4 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                    <span class="text-xs font-medium text-logo-forest/60">Identifiant</span>
                </div>
                <p class="text-lg font-bold text-logo-forest">#{{ $registration->id }}</p>
            </div>
        </div>
    </div>
</div>

                    <!-- Enhanced notes section -->
                    @if($registration->notes)
                    <div class="glass-card rounded-2xl p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-logo-teal to-logo-forest flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-logo-forest">Notes</h2>
                        </div>
                        <div class="p-4 rounded-xl bg-white/40 border border-logo-forest/10">
                            <p class="text-logo-forest leading-relaxed">{{ $registration->notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Enhanced status card with better visual design -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                            Statuts
                        </h3>
                        
                        <div class="space-y-3">
                           @php
    $statusColors = [
        'pending' => ['bg' => 'yellow', 'label' => 'En attente'],
        'confirmed' => ['bg' => 'green', 'label' => 'Confirmé'],
        'cancelled' => ['bg' => 'red', 'label' => 'Annulé'],
        'rejected' => ['bg' => 'gray', 'label' => 'Rejeté'],
        'waitlist' => ['bg' => 'blue', 'label' => 'File d\'attente'],
    ];


                                $paymentColors = [
                                    'unpaid' => ['bg' => 'red', 'label' => 'Non payé'],
                                    'paid' => ['bg' => 'green', 'label' => 'Payé'],
                                    'refunded' => ['bg' => 'yellow', 'label' => 'Remboursé'],
                                ];
                                
                                $currentStatusInfo = $statusColors[$registration->status] ?? ['bg' => 'gray', 'label' => ucfirst($registration->status)];
                                $currentPaymentInfo = $paymentColors[$registration->payment_status] ?? ['bg' => 'gray', 'label' => ucfirst($registration->payment_status)];
                            @endphp

                            <div class="p-4 rounded-xl border-2 border-{{ $currentStatusInfo['bg'] }}-200 bg-{{ $currentStatusInfo['bg'] }}-50">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-{{ $currentStatusInfo['bg'] }}-500 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $currentStatus['icon'] }}"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-{{ $currentStatusInfo['bg'] }}-600 font-medium mb-0.5">Inscription</p>
                                        <p class="font-bold text-{{ $currentStatusInfo['bg'] }}-700">{{ $currentStatusInfo['label'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 rounded-xl border-2 border-{{ $currentPaymentInfo['bg'] }}-200 bg-{{ $currentPaymentInfo['bg'] }}-50">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-{{ $currentPaymentInfo['bg'] }}-500 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M21 18v1c0 1.1-.9 2-2 2H5c-1.11 0-2-.9-2-2V5c0-1.1.89-2 2-2h14c1.1 0 2 .9 2 2v1h-9c-1.11 0-2 .9-2 2v8c0 1.1.89 2 2 2h9zm-9-2h10V8H12v8zm4-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-{{ $currentPaymentInfo['bg'] }}-600 font-medium mb-0.5">Paiement</p>
                                        <p class="font-bold text-{{ $currentPaymentInfo['bg'] }}-700">{{ $currentPaymentInfo['label'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Attendance Tracking Section -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                            </svg>
                            Suivi de Présence
                        </h3>
                        
                        @if($registration->attendance)
                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-4 rounded-xl bg-green-50 border border-green-200">
                                    <p class="text-sm text-green-600 mb-1">Check-in</p>
                                    <p class="font-semibold text-green-800">
                                        {{ $registration->attendance->check_in_time?->format('d/m/Y H:i') ?? 'Non effectué' }}
                                    </p>
                                </div>
                                <div class="p-4 rounded-xl bg-blue-50 border border-blue-200">
                                    <p class="text-sm text-blue-600 mb-1">Check-out</p>
                                    <p class="font-semibold text-blue-800">
                                        {{ $registration->attendance->check_out_time?->format('d/m/Y H:i') ?? 'Non effectué' }}
                                    </p>
                                </div>
                            </div>
                            
                            @if($registration->attendance->feedback_rating)
                            <div class="p-4 rounded-xl bg-yellow-50 border border-yellow-200">
                                <p class="text-sm text-yellow-600 mb-2">Feedback</p>
                                <div class="flex items-center gap-2 mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-5 h-5 {{ $i <= $registration->attendance->feedback_rating ? 'text-yellow-500' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                        </svg>
                                    @endfor
                                </div>
                                @if($registration->attendance->feedback_comment)
                                <p class="text-sm text-gray-700">{{ $registration->attendance->feedback_comment }}</p>
                                @endif
                            </div>
                            @endif
                        </div>
                        @else
                        <div class="text-center py-4">
                            <p class="text-gray-500">Aucun suivi de présence enregistré</p>
                            <!-- REMOVED: Check-in button that was here -->
                        </div>
                        @endif
                    </div>

                    <!-- Enhanced actions card -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm5 11h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                            </svg>
                            Actions
                        </h3>
                        
                        <div class="space-y-3">
                            <!-- Delete button - only shown if registration can be cancelled -->
                            @if($registration->canBeCancelled() && !$registration->has_attended)
                                <button type="button" onclick="openDeleteModal()" class="w-full px-4 py-3 rounded-xl border-2 border-red-200 text-red-600 hover:bg-red-50 transition-all duration-300 font-medium flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Annuler l'inscription
                                </button>
                                
                                <!-- Hidden form for deletion -->
                                <form id="delete-form" action="{{ route('registrations.destroy', $registration) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            @else
                                <!-- Information message if cannot cancel -->
                                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-center">
                                    <svg class="w-5 h-5 text-yellow-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                    <p class="text-yellow-700 text-sm">
                                        @if($registration->has_attended)
                                            Vous ne pouvez pas annuler cette inscription car vous avez déjà participé à l'événement.
                                        @elseif($registration->status === 'cancelled')
                                            Cette inscription est déjà annulée et sera supprimée définitivement après 24 heures.
                                        @else
                                            Cette inscription ne peut pas être annulée.
                                        @endif
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Added custom delete confirmation modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="glass-card rounded-2xl max-w-md w-full p-6 transform scale-95 opacity-0 transition-all duration-300" id="deleteModalContent">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">Confirmer la suppression</h3>
                    <p class="text-white text-sm mt-1">Cette action est irréversible</p>
                </div>
            </div>
            
           <p class="text-white mb-6">
    Êtes-vous sûr de vouloir annuler l'inscription #{{ $registration->id }} ? 
    Le statut sera marqué comme "annulé" et le paiement sera remboursé.
</p>

            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-3 rounded-xl bg-white/50 border border-logo-forest/20 text-logo-forest hover:bg-logo-forest/5 transition-all duration-300 font-medium">
                    Annuler
                </button>
                <button onclick="confirmDelete()" class="flex-1 px-4 py-3 rounded-xl bg-gradient-to-r from-red-500 to-red-600 text-white font-semibold hover:shadow-lg hover:shadow-red-500/20 transition-all duration-300">
                    Supprimer
                </button>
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
    </style>

    <script>
        function openDeleteModal() {
            const modal = document.getElementById('deleteModal');
            const content = document.getElementById('deleteModalContent');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            const content = document.getElementById('deleteModalContent');
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }

        function confirmDelete() {
            document.getElementById('delete-form').submit();
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });

        // Close modal on backdrop click
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>
</x-registrations-layout>