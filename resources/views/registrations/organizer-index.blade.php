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
                            📋 Gestion des Inscriptions
                        </h1>
                        <p class="text-logo-forest/70 mt-2">
                            Gérez toutes les inscriptions aux événements
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('attendances.index') }}" 
                           class="flex items-center gap-2 px-6 py-3 bg-logo-teal text-white rounded-xl hover:shadow-lg transition font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Gérer les présences
                        </a>

                        <a href="{{ route('attendance.organizer-dashboard') }}" 
            class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-lg hover:shadow-lg transition">
            <span>🤖 Coach IA</span>
        </a>
                    </div>
                </div>
            </div>



            <!-- Enhanced Filters -->
            <div class="glass-card rounded-2xl p-6 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Event Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-logo-forest mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Événement
                        </label>
                        <select name="event_id" class="w-full px-4 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/50 focus:border-logo-green/30 transition-all duration-300 bg-white/50">
                            <option value="">Tous les événements</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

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

                    <!-- Participant Name Search -->
                    <div>
                        <label class="block text-sm font-semibold text-logo-forest mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Recherche participant
                        </label>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Nom ou email..."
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
                        <a href="{{ route('registrations.index') }}" 
                           class="flex-1 px-6 py-3 bg-logo-forest/10 text-logo-forest rounded-xl hover:bg-logo-forest/20 transition-all duration-300 text-center font-medium flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Réinitialiser
                        </a>
                    </div>

                    <!-- Active Filters Badges -->
                    @if(request()->anyFilled(['event_id', 'status', 'payment_status', 'search']))
                    <div class="md:col-span-4 pt-2">
                        <div class="flex flex-wrap gap-2">
                            <span class="text-sm text-logo-forest/70 font-medium">Filtres actifs :</span>
                            @if(request('event_id'))
                                @php $event = $events->firstWhere('id', request('event_id')); @endphp
                                @if($event)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-800">
                                    Événement: {{ $event->title }}
                                    <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except(['event_id', 'page']))) }}" class="ml-1 hover:text-blue-900">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </a>
                                </span>
                                @endif
                            @endif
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
                        <div class="text-2xl font-bold text-yellow-600">{{ $pendingCount ?? 0 }}</div>
                        <div class="text-sm text-yellow-700 font-medium">En attente</div>
                    </div>
                    <div class="p-4 bg-purple-50 rounded-xl border border-purple-200">
                        <div class="text-2xl font-bold text-purple-600">{{ $paidCount ?? 0 }}</div>
                        <div class="text-sm text-purple-700 font-medium">Payés</div>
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
                <div class="glass-card rounded-2xl p-12 text-center">
                    <svg class="w-16 h-16 text-logo-forest/40 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <h3 class="text-xl font-bold text-logo-forest mb-2">Aucune inscription trouvée</h3>
                    <p class="text-logo-forest/70 mb-4">Aucune inscription ne correspond aux critères de filtrage.</p>
                    <a href="{{ route('registrations.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-logo-green text-white rounded-lg hover:bg-logo-teal transition">
                        Voir toutes les inscriptions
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
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Participant</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Événement</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Notes</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Date d'inscription</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Statut</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Paiement</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-logo-forest/5">
                                @foreach($registrations as $registration)
                                    <tr class="hover:bg-logo-forest/2 transition-colors">
                                        <td class="py-4">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-logo-teal to-logo-dark-teal flex items-center justify-center text-white text-sm font-medium">
                                                    {{ strtoupper(substr($registration->user->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="font-medium text-logo-forest">{{ $registration->user->name }}</div>
                                                    <div class="text-sm text-logo-forest/60">{{ $registration->user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4">
                                            <a href="{{ route('events.show', $registration->event) }}" 
                                               class="text-logo-forest font-medium hover:text-logo-teal transition-colors">
                                                {{ $registration->event->title }}
                                            </a>
                                            <div class="text-sm text-logo-forest/60">
                                                {{ $registration->event->date->format('d M Y - H:i') }}
                                            </div>
                                        </td>
                                        <td class="py-4">
                                            @if($registration->notes)
                                                <div class="max-w-xs">
                                                    <p class="text-sm text-logo-forest/70 truncate" title="{{ $registration->notes }}">
                                                        {{ Str::limit($registration->notes, 20) }}
                                                    </p>
                                                    <button onclick="showNotesModal('{{ $registration->notes }}')" 
                                                            class="text-xs text-logo-teal hover:text-logo-green mt-1">
                                                        Voir plus
                                                    </button>
                                                </div>
                                            @else
                                                <span class="text-sm text-logo-forest/40">Aucune note</span>
                                            @endif
                                        </td>
                                        <td class="py-4 text-logo-forest/70">
                                            {{ $registration->registration_date->format('d M Y - H:i') }}
                                        </td>
                                        <td class="py-4">
                                            <form action="{{ route('registrations.update-status', $registration) }}" method="POST" class="inline">
                                                @csrf
                                                <select name="status" 
                                                        onchange="this.form.submit()"
                                                        class="text-sm px-2 py-1 rounded-lg border border-logo-forest/20 bg-white/50 focus:outline-none focus:ring-2 focus:ring-logo-green/50 transition-all duration-300
                                                            @if($registration->status === 'confirmed') bg-green-100 text-green-800
                                                            @elseif($registration->status === 'pending') bg-yellow-100 text-yellow-800
                                                            @elseif($registration->status === 'cancelled') bg-red-100 text-red-800
                                                            @else bg-gray-100 text-gray-800
                                                            @endif">
                                                    <option value="pending" {{ $registration->status === 'pending' ? 'selected' : '' }}>En attente</option>
                                                    <option value="confirmed" {{ $registration->status === 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                                                    <option value="cancelled" {{ $registration->status === 'cancelled' ? 'selected' : '' }}>Annulé</option>
                                                    <option value="waitlist" {{ $registration->status === 'waitlist' ? 'selected' : '' }}>File d'attente</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="py-4">
                                            <form action="{{ route('registrations.update-payment-status', $registration) }}" method="POST" class="inline">
                                                @csrf
                                                <select name="payment_status" 
                                                        onchange="this.form.submit()"
                                                        class="text-sm px-2 py-1 rounded-lg border border-logo-forest/20 bg-white/50 focus:outline-none focus:ring-2 focus:ring-logo-green/50 transition-all duration-300
                                                            @if($registration->payment_status === 'paid') bg-green-100 text-green-800
                                                            @elseif($registration->payment_status === 'unpaid') bg-yellow-100 text-yellow-800
                                                            @else bg-red-100 text-red-800
                                                            @endif">
                                                    <option value="unpaid" {{ $registration->payment_status === 'unpaid' ? 'selected' : '' }}>Non payé</option>
                                                    <option value="paid" {{ $registration->payment_status === 'paid' ? 'selected' : '' }}>Payé</option>
                                                    <option value="refunded" {{ $registration->payment_status === 'refunded' ? 'selected' : '' }}>Remboursé</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="py-4">
                                            <div class="flex items-center space-x-2">
                                                <!-- Voir Button -->
                                                <a href="{{ route('registrations.show', $registration) }}" 
                                                   class="flex items-center gap-1 px-3 py-2 bg-logo-teal/20 text-logo-forest rounded-lg hover:bg-logo-teal/30 transition-colors text-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    Voir
                                                </a>
                                                
                                                <!-- Check-in/Check-out states -->
                                                @if(!$registration->attendance)
                                                    @if($registration->status === 'confirmed' && ($registration->payment_status === 'paid' || $registration->payment_status === 'unpaid'))
                                                        <form action="{{ route('attendances.check-in', $registration) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit" 
                                                                    class="flex items-center gap-1 px-3 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-colors text-sm">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                                </svg>
                                                                Check-in
                                                                @if($registration->payment_status === 'unpaid')
                                                                    (Auto-pay)
                                                                @endif
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="flex items-center gap-1 px-3 py-2 bg-gray-100 text-gray-500 rounded-lg text-sm cursor-not-allowed" 
                                                              title="{{ $registration->status !== 'confirmed' ? 'Statut doit être confirmé' : 'Paiement non valide' }}">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                            </svg>
                                                            @if($registration->status !== 'confirmed')
                                                                Statut: {{ ucfirst($registration->status) }}
                                                            @else
                                                                Paiement: {{ ucfirst($registration->payment_status) }}
                                                            @endif
                                                        </span>
                                                    @endif
                                                @elseif($registration->attendance && !$registration->attendance->check_out_time)
                                                    <form action="{{ route('attendances.check-out', $registration) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" 
                                                                class="flex items-center gap-1 px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors text-sm">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                                            </svg>
                                                            Check-out
                                                        </button>
                                                    </form>
                                                @else
                                                    <!-- Already checked out state -->
                                                    <span class="flex items-center gap-1 px-3 py-2 bg-gray-100 text-gray-600 rounded-lg text-sm cursor-default">
                                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        </svg>
                                                        Déjà sorti
                                                    </span>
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

    <!-- Notes Modal -->
    <div id="notesModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
            <div class="p-6">
                <h3 class="text-xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent mb-4">
                    📝 Notes d'Inscription
                </h3>
                <p id="notesContent" class="text-logo-forest/70 whitespace-pre-wrap bg-logo-forest/5 rounded-xl p-4"></p>
                <div class="mt-6 text-center">
                    <button onclick="closeNotesModal()" class="px-6 py-2 bg-logo-forest/10 text-logo-forest rounded-xl hover:bg-logo-forest/20 transition">
                        Fermer
                    </button>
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

    <script>
        // Notes modal functions
        function showNotesModal(notes) {
            document.getElementById('notesContent').textContent = notes;
            document.getElementById('notesModal').classList.remove('hidden');
        }

        function closeNotesModal() {
            document.getElementById('notesModal').classList.add('hidden');
        }

        // Close modal on backdrop click
        document.getElementById('notesModal').addEventListener('click', function(e) {
            if (e.target === this) closeNotesModal();
        });

        // Auto-submit form when filters change (optional)
        document.querySelectorAll('select[name="event_id"], select[name="status"], select[name="payment_status"]').forEach(select => {
            select.addEventListener('change', function() {
                this.form.submit();
            });
        });



        //! new
// 1. Analyse des absences
async function loadAbsenceAnalysis(eventId) {
    if (!eventId) {
        alert('Veuillez sélectionner un événement d\'abord');
        return;
    }

    const container = document.getElementById('absence-analysis');
    container.innerHTML = '<div class="flex items-center gap-2 text-orange-600"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-orange-500"></div><span>Analyse en cours...</span></div>';

    try {
        const response = await fetch(`/ai/events/${eventId}/absence-analysis`);
        const data = await response.json();
        
        if (data.success) {
            container.innerHTML = `<div class="text-orange-700 whitespace-pre-line">${data.analysis}</div>`;
        } else {
            container.innerHTML = '<span class="text-red-600">Erreur d\'analyse</span>';
        }
    } catch (error) {
        container.innerHTML = '<span class="text-red-600">Erreur de connexion</span>';
    }
}

// 2. Prédiction présence
async function loadAttendancePrediction(eventId) {
    if (!eventId) {
        alert('Veuillez sélectionner un événement d\'abord');
        return;
    }

    const container = document.getElementById('attendance-prediction');
    container.innerHTML = '<div class="flex items-center gap-2 text-blue-600"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-500"></div><span>Prédiction en cours...</span></div>';

    try {
        const response = await fetch(`/ai/events/${eventId}/attendance-prediction`);
        const data = await response.json();
        
        if (data.success) {
            container.innerHTML = `<div class="text-blue-700 whitespace-pre-line">${data.prediction}</div>`;
        } else {
            container.innerHTML = '<span class="text-red-600">Erreur de prédiction</span>';
        }
    } catch (error) {
        container.innerHTML = '<span class="text-red-600">Erreur de connexion</span>';
    }
}

// 3. Segmentation participants
async function loadParticipantSegmentation(eventId) {
    if (!eventId) {
        alert('Veuillez sélectionner un événement d\'abord');
        return;
    }

    const container = document.getElementById('participant-segmentation');
    container.innerHTML = '<div class="flex items-center gap-2 text-purple-600"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-purple-500"></div><span>Segmentation en cours...</span></div>';

    try {
        const response = await fetch(`/ai/events/${eventId}/participant-segmentation`);
        const data = await response.json();
        
        if (data.success) {
            container.innerHTML = `<div class="text-purple-700 whitespace-pre-line">${data.segmentation}</div>`;
        } else {
            container.innerHTML = '<span class="text-red-600">Erreur de segmentation</span>';
        }
    } catch (error) {
        container.innerHTML = '<span class="text-red-600">Erreur de connexion</span>';
    }
}

// 4. Analyse feedbacks
async function loadFeedbackAnalysis(eventId) {
    if (!eventId) {
        alert('Veuillez sélectionner un événement d\'abord');
        return;
    }

    const container = document.getElementById('feedback-analysis');
    container.innerHTML = '<div class="flex items-center gap-2 text-green-600"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-green-500"></div><span>Analyse en cours...</span></div>';

    try {
        const response = await fetch(`/ai/events/${eventId}/feedback-analysis`);
        const data = await response.json();
        
        if (data.success) {
            container.innerHTML = `<div class="text-green-700 whitespace-pre-line">${data.sentiment}</div>`;
        } else {
            container.innerHTML = '<span class="text-red-600">Erreur d\'analyse</span>';
        }
    } catch (error) {
        container.innerHTML = '<span class="text-red-600">Erreur de connexion</span>';
    }
}

// 5. Générer rappel personnalisé (pour organizer-show.blade.php)
async function generateSmartReminder(registrationId) {
    const container = document.getElementById('smart-reminder');
    const content = document.getElementById('reminder-content');
    
    content.innerHTML = '<div class="flex items-center gap-2 text-blue-600"><div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-500"></div><span>Génération du message...</span></div>';
    container.classList.remove('hidden');

    try {
        const response = await fetch(`/ai/registrations/${registrationId}/smart-reminder`);
        const data = await response.json();
        
        if (data.success) {
            content.innerHTML = data.reminder;
        } else {
            content.innerHTML = 'Erreur lors de la génération du message.';
        }
    } catch (error) {
        content.innerHTML = 'Erreur de connexion.';
    }
}

// Copier le rappel généré
function copyReminder() {
    const content = document.getElementById('reminder-content').innerText;
    navigator.clipboard.writeText(content).then(() => {
        alert('Message copié dans le presse-papier !');
    });
}

    </script>
</x-registrations-layout>