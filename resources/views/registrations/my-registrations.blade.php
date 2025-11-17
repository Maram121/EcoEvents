<x-registrations-layout>
    <div class="min-h-screen py-12 relative overflow-hidden">
        <!-- Background -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute w-80 h-80 bg-gradient-to-br from-logo-green/15 to-logo-teal/15 rounded-full blur-3xl animate-float-slow" style="top: 15%; left: -5%;"></div>
            <div class="absolute w-60 h-60 bg-gradient-to-br from-logo-teal/10 to-logo-forest/10 rounded-full blur-2xl animate-float-reverse" style="top: 65%; right: -3%;"></div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <!-- Header -->
            <div class="glass-card rounded-3xl p-8 mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                            📋 Mes Inscriptions
                        </h1>
                        <p class="text-logo-forest/70 mt-2">
                            Gérez vos inscriptions aux événements et suivez votre statut
                        </p>
                    </div>
                    <div class="flex gap-4 flex-col">
                    <a href="{{ route('events.index') }}" 
                       class="flex items-center gap-2 px-6 py-3 bg-logo-green text-white rounded-xl hover:shadow-lg transition font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Nouvelle inscription
                    </a>

                    <a href="{{ route('attendance.participant-dashboard') }}" 
            class="flex items-center text-center flex justify-center align-center px-4 py-2 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-lg hover:shadow-lg transition">
            <span>🤖 Coach IA</span>
        </a>

                </div>
                </div>
            </div>

            <!-- Enhanced Filters -->
            <div class="glass-card rounded-2xl p-6 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Status Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-logo-forest mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Statut inscription
                        </label>
                        <select name="status" class="w-full px-4 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/50 focus:border-logo-green/30 transition-all duration-300 bg-white/50">
                            <option value="">Tous les statuts</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                            <option value="waitlist" {{ request('status') == 'waitlist' ? 'selected' : '' }}>Liste d'attente</option>
                        </select>
                    </div>

                    <!-- Payment Status Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-logo-forest mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                            </svg>
                            Statut paiement
                        </label>
                        <select name="payment_status" class="w-full px-4 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/50 focus:border-logo-green/30 transition-all duration-300 bg-white/50">
                            <option value="">Tous les statuts</option>
                            <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Non payé</option>
                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Payé</option>
                            <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>Remboursé</option>
                        </select>
                    </div>

                    <!-- Attendance Status Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-logo-forest mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Présence
                        </label>
                        <select name="attendance_status" class="w-full px-4 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/50 focus:border-logo-green/30 transition-all duration-300 bg-white/50">
                            <option value="">Tous</option>
                            <option value="present" {{ request('attendance_status') == 'present' ? 'selected' : '' }}>Présent</option>
                            <option value="absent" {{ request('attendance_status') == 'absent' ? 'selected' : '' }}>Absent</option>
                        </select>
                    </div>

                    <!-- Event Search Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-logo-forest mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Recherche événement
                        </label>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Nom de l'événement..."
                               class="w-full px-4 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/50 focus:border-logo-green/30 transition-all duration-300 bg-white/50">
                    </div>

                    <!-- Action Buttons -->
                    <div class="md:col-span-4 flex gap-3 pt-2">
                        <button type="submit" 
                                class="flex-1 px-6 py-3 bg-logo-green text-white rounded-xl hover:shadow-lg transition-all duration-300 font-medium flex items-center justify-center gap-2 hover:bg-logo-teal">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"/>
                            </svg>
                            Appliquer les filtres
                        </button>
                        <a href="{{ route('registrations.my-registrations') }}" 
                           class="flex-1 px-6 py-3 bg-logo-forest/10 text-logo-forest rounded-xl hover:bg-logo-forest/20 transition-all duration-300 text-center font-medium flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Réinitialiser
                        </a>
                    </div>

                    <!-- Active Filters Badges -->
                    @if(request()->anyFilled(['status', 'payment_status', 'attendance_status', 'search']))
                    <div class="md:col-span-4 pt-2">
                        <div class="flex flex-wrap gap-2">
                            <span class="text-sm text-logo-forest/70 font-medium">Filtres actifs :</span>
                            @if(request('status'))
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800">
                                    Statut: {{ ucfirst(request('status')) }}
                                    <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except(['status', 'page']))) }}" class="ml-1 hover:text-yellow-900">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </a>
                                </span>
                            @endif
                            @if(request('payment_status'))
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs bg-green-100 text-green-800">
                                    Paiement: {{ ucfirst(request('payment_status')) }}
                                    <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except(['payment_status', 'page']))) }}" class="ml-1 hover:text-green-900">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </a>
                                </span>
                            @endif
                            @if(request('attendance_status'))
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-800">
                                    Présence: {{ ucfirst(request('attendance_status')) }}
                                    <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except(['attendance_status', 'page']))) }}" class="ml-1 hover:text-blue-900">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </a>
                                </span>
                            @endif
                            @if(request('search'))
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs bg-purple-100 text-purple-800">
                                    Recherche: "{{ request('search') }}"
                                    <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except(['search', 'page']))) }}" class="ml-1 hover:text-purple-900">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </a>
                                </span>
                            @endif
                        </div>
                    </div>
                    @endif
                </form>
            </div>

            <!-- Statistics Summary -->
            <div class="glass-card rounded-2xl p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center">
                    <div class="p-4 bg-blue-50 rounded-xl border border-blue-200">
                        <div class="text-2xl font-bold text-blue-600">{{ $registrations->total() }}</div>
                        <div class="text-sm text-blue-700 font-medium">Total inscriptions</div>
                    </div>
                    <div class="p-4 bg-green-50 rounded-xl border border-green-200">
                        <div class="text-2xl font-bold text-green-600">{{ $confirmedCount ?? 0 }}</div>
                        <div class="text-sm text-green-700 font-medium">Confirmés</div>
                    </div>
                    <div class="p-4 bg-yellow-50 rounded-xl border border-yellow-200">
                        <div class="text-2xl font-bold text-yellow-600">{{ $paidCount ?? 0 }}</div>
                        <div class="text-sm text-yellow-700 font-medium">Payés</div>
                    </div>
                    <div class="p-4 bg-purple-50 rounded-xl border border-purple-200">
                        <div class="text-2xl font-bold text-purple-600">{{ $presentCount ?? 0 }}</div>
                        <div class="text-sm text-purple-700 font-medium">Présences</div>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="glass-card rounded-2xl p-6 mb-6 border-l-4 border-logo-green bg-logo-green/10">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-logo-forest font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if($registrations->isEmpty())
                <!-- Empty State -->
                <div class="glass-card rounded-2xl p-12 text-center">
                    <svg class="w-16 h-16 text-logo-forest/40 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <h3 class="text-xl font-bold text-logo-forest mb-2">Aucune inscription trouvée</h3>
                    <p class="text-logo-forest/70 mb-6">Aucune inscription ne correspond aux critères de filtrage.</p>
                    <a href="{{ route('registrations.my-registrations') }}" 
                       class="inline-flex items-center px-4 py-2 bg-logo-green text-white rounded-lg hover:bg-logo-teal transition">
                        Voir toutes mes inscriptions
                    </a>
                </div>
            @else
                <!-- Rest of your table content remains the same -->
                <!-- Registrations Table -->
                <div class="glass-card rounded-2xl p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-logo-forest/10">
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Événement</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Date de l'événement</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Date d'inscription</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Statut</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Paiement</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Présence</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Notes</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-logo-forest/5">
                                @foreach($registrations as $registration)
                                    <tr class="hover:bg-logo-forest/2 transition-colors">
                                        <td class="py-4">
                                            @if($registration->event)
                                                <a href="{{ route('events.show', $registration->event) }}" 
                                                   class="text-logo-forest font-medium hover:text-logo-teal transition-colors">
                                                    {{ $registration->event->title }}
                                                </a>
                                            @else
                                                <span class="text-logo-forest/50">Événement non trouvé</span>
                                            @endif
                                        </td>
                                        <td class="py-4 text-logo-forest/70">
                                            @if($registration->event && $registration->event->date)
                                                {{ $registration->event->date->format('d M Y - H:i') }}
                                            @else
                                                <span class="text-logo-forest/50">Date non définie</span>
                                            @endif
                                        </td>
                                        <td class="py-4 text-logo-forest/70">
                                            @if($registration->registration_date)
                                                {{ $registration->registration_date->format('d M Y - H:i') }}
                                            @else
                                                <span class="text-logo-forest/50">N/A</span>
                                            @endif
                                        </td>
                                       <td class="py-4">
    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
        @if($registration->status === 'confirmed') bg-green-100 text-green-800
        @elseif($registration->status === 'pending') bg-yellow-100 text-yellow-800
        @elseif($registration->status === 'cancelled') bg-red-100 text-red-800
        @else bg-gray-100 text-gray-800
        @endif">
        {{ ucfirst($registration->status) }}
    </span>
</td>
                                        <td class="py-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                                @if($registration->payment_status === 'paid') bg-green-100 text-green-800
                                                @else bg-yellow-100 text-yellow-800
                                                @endif">
                                                {{ ucfirst($registration->payment_status) }}
                                            </span>
                                        </td>
                                        <td class="py-4">
                                            @if($registration->has_attended)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    Présent
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                    Absent
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 text-logo-forest/70">
                                            @if($registration->notes)
                                                <div class="group relative">
                                                    <span class="cursor-help border-b border-dashed border-logo-forest/30">
                                                        {{ Str::limit($registration->notes, 20) }}
                                                    </span>
                                                    <div class="absolute bottom-full left-0 mb-2 px-3 py-2 bg-logo-forest text-white text-sm rounded-lg opacity-0 group-hover:opacity-100 transition-opacity z-10 min-w-[200px]">
                                                        {{ $registration->notes }}
                                                        <div class="absolute top-full left-4 -mt-1 border-4 border-transparent border-t-logo-forest"></div>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-logo-forest/50">Aucune note</span>
                                            @endif
                                        </td>
                                        <td class="py-4">
    <div class="flex items-center space-x-2">
        <a href="{{ route('registrations.show', $registration) }}" 
           class="flex items-center gap-1 px-3 py-2 bg-logo-teal/20 text-logo-forest rounded-lg hover:bg-logo-teal/30 transition-colors text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            Voir
        </a>
        
        <!-- Delete/Cancel button - only shown if registration can be cancelled (not checked in and not already cancelled) -->
        @if($registration->canBeCancelled() && !$registration->has_attended)
            <form action="{{ route('registrations.destroy', $registration) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        onclick="return confirm('Êtes-vous sûr de vouloir annuler cette inscription ? Le statut sera marqué comme annulé et le paiement sera remboursé.')"
                        class="flex items-center gap-1 px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Annuler
                </button>
            </form>
        @endif
    </div>
</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6 pt-6 border-t border-logo-forest/10">
                        {{ $registrations->links() }}
                    </div>
                </div>
            @endif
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

    <script>
        // Auto-submit form when filters change (optional)
        document.querySelectorAll('select[name="status"], select[name="payment_status"], select[name="attendance_status"]').forEach(select => {
            select.addEventListener('change', function() {
                this.form.submit();
            });
        });
    </script>
</x-registrations-layout>