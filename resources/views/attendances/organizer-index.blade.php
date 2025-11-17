{{-- In attendances/organizer-index.blade.php --}}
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
                            📊 Gestion des Présences
                        </h1>
                        <p class="text-logo-forest/70 mt-2">
                            Suivi et gestion de la présence aux événements
                        </p>

                    </div>
                    
                <div class="flex gap-4 flex-col">
                <!-- <a href="{{ route('ai.coach') }}" 
                class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-lg hover:shadow-lg transition">
                <span>🤖 Coach IA</span>
            </a> -->
            <a href="{{ route('attendance.organizer-dashboard') }}" 
            class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-lg hover:shadow-lg transition">
            <span>🤖 Coach IA</span>
        </a>
    </div>
                   
                </div>
            </div>




<script>

// Replace the insights loading function with this advanced version
async function loadAdvancedInsights(eventId) {
    const container = document.getElementById('advanced-insights');
    
    try {
        console.log('Loading ADVANCED insights for event:', eventId);
        
        const response = await fetch(`/ai/events/${eventId}/advanced-insights`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('Advanced AI Response:', data);
        
        if (data.success) {
            // Format the insights with proper line breaks and styling
            const formattedInsights = data.insights.replace(/\n/g, '<br>');
            container.innerHTML = `
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-2xl p-6 border border-purple-200">
                    <div class="prose prose-sm max-w-none text-logo-forest">
                        ${formattedInsights}
                    </div>
                    <div class="mt-4 pt-4 border-t border-purple-200 flex items-center justify-between">
                        <span class="text-xs text-purple-600">🤖 Analyse générée par IA</span>
                        <span class="text-xs text-purple-600">🕒 ${new Date().toLocaleTimeString()}</span>
                    </div>
                </div>
            `;
        } else {
            container.innerHTML = `
                <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6 text-center">
                    <p class="text-yellow-700">L'analyse IA n'est pas disponible pour le moment.</p>
                    <button onclick="loadAdvancedInsights(${eventId})" class="mt-2 text-sm bg-yellow-100 text-yellow-700 px-3 py-1 rounded hover:bg-yellow-200 transition">
                        Réessayer
                    </button>
                </div>
            `;
        }
    } catch (error) {
        console.error('Advanced insights error:', error);
        container.innerHTML = `
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6 text-center">
                <p class="text-red-700">Erreur de connexion à l'IA.</p>
                <p class="text-sm text-red-600 mt-1">Veuillez vérifier votre connexion et réessayer.</p>
            </div>
        `;
    }
}

// Update the route
window.loadAdvancedInsights = loadAdvancedInsights;
</script>

            <!-- Enhanced Filters -->
            <div class="glass-card rounded-2xl p-6 mb-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Event Filter -->
                   <!-- Replace the event filter section with this: -->
<div>
    <label class="block text-sm font-semibold text-logo-forest mb-2">
        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        Événement
    </label>
    <select name="event_id" class="w-full px-4 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/50 focus:border-logo-green/30 transition-all duration-300 bg-white/50">
        <option value="">Tous les événements</option>
        @isset($events)
            @foreach($events as $event)
                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                    {{ $event->title }}
                </option>
            @endforeach
        @else
            <!-- Fallback if events variable is not available -->
            <option value="">Chargement des événements...</option>
        @endisset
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
                            <option value="checked_out" {{ request('attendance_status') == 'checked_out' ? 'selected' : '' }}>Check-out fait</option>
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
                        <a href="{{ route('attendances.index') }}" 
                           class="flex-1 px-6 py-3 bg-logo-forest/10 text-logo-forest rounded-xl hover:bg-logo-forest/20 transition-all duration-300 text-center font-medium flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Réinitialiser
                        </a>
                    </div>

                    <!-- Active Filters Badges -->
                  <!-- Active Filters Badges -->
@if(request()->anyFilled(['event_id', 'status', 'attendance_status', 'search']))
<div class="md:col-span-4 pt-2">
    <div class="flex flex-wrap gap-2">
        <span class="text-sm text-logo-forest/70 font-medium">Filtres actifs :</span>
        @if(request('event_id'))
            @php $event = isset($events) ? $events->firstWhere('id', request('event_id')) : null; @endphp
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
        @if(request('attendance_status'))
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs bg-green-100 text-green-800">
                Présence: {{ ucfirst(str_replace('_', ' ', request('attendance_status'))) }}
                <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except(['attendance_status', 'page']))) }}" class="ml-1 hover:text-green-900">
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

            <!-- Statistics Summary -->
            <div class="glass-card rounded-2xl p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center">
                    <div class="p-4 bg-blue-50 rounded-xl border border-blue-200">
                        <div class="text-2xl font-bold text-blue-600">{{ $registrations->total() }}</div>
                        <div class="text-sm text-blue-700 font-medium">Total inscriptions</div>
                    </div>
                    <div class="p-4 bg-green-50 rounded-xl border border-green-200">
                        <div class="text-2xl font-bold text-green-600">{{ $presentCount ?? 0 }}</div>
                        <div class="text-sm text-green-700 font-medium">Présents</div>
                    </div>
                    <div class="p-4 bg-red-50 rounded-xl border border-red-200">
                        <div class="text-2xl font-bold text-red-600">{{ $absentCount ?? 0 }}</div>
                        <div class="text-sm text-red-700 font-medium">Absents</div>
                    </div>
                    <div class="p-4 bg-purple-50 rounded-xl border border-purple-200">
                        <div class="text-2xl font-bold text-purple-600">
                            {{ $registrations->total() > 0 ? number_format(($presentCount / $registrations->total()) * 100, 1) : 0 }}%
                        </div>
                        <div class="text-sm text-purple-700 font-medium">Taux présence</div>
                    </div>
                </div>
            </div>

            @if($registrations->isEmpty())
                <div class="glass-card rounded-2xl p-12 text-center">
                    <svg class="w-16 h-16 text-logo-forest/40 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <h3 class="text-xl font-bold text-logo-forest mb-2">Aucune inscription trouvée</h3>
                    <p class="text-logo-forest/70 mb-4">Aucune inscription ne correspond aux critères de filtrage.</p>
                    <a href="{{ route('attendances.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-logo-green text-white rounded-lg hover:bg-logo-teal transition">
                        Voir toutes les inscriptions
                    </a>
                </div>
            @else
                <!-- Registrations Table -->
                <div class="glass-card rounded-2xl p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-logo-forest/10">
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Participant</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Événement</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Présence</th>
                                    <th class="pb-4 text-left text-logo-forest font-semibold">Feedback</th>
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
                                            <div class="text-logo-forest font-medium">{{ $registration->event->title }}</div>
                                            <div class="text-sm text-logo-forest/60">
                                                {{ $registration->event->date->format('d M Y - H:i') }}
                                            </div>
                                        </td>
                                        <td class="py-4">
                                            @if($registration->attendance)
                                                <div class="space-y-1">
                                                    <div class="flex items-center space-x-2 text-sm">
                                                        <svg class="w-4 h-4 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        <span class="text-logo-forest/70">Check-in: {{ $registration->attendance->check_in_time?->format('H:i') }}</span>
                                                    </div>
                                                    @if($registration->attendance->check_out_time)
                                                    <div class="flex items-center space-x-2 text-sm">
                                                        <svg class="w-4 h-4 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        <span class="text-logo-forest/70">Check-out: {{ $registration->attendance->check_out_time->format('H:i') }}</span>
                                                    </div>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    Absent
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4">
                                            @if($registration->attendance && $registration->attendance->feedback_rating)
                                                <div class="space-y-2">
                                                    <div class="flex items-center space-x-1">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <svg class="w-4 h-4 {{ $i <= $registration->attendance->feedback_rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                                            </svg>
                                                        @endfor
                                                        <span class="text-xs text-logo-forest/60 ml-1">({{ $registration->attendance->feedback_rating }}/5)</span>
                                                    </div>
                                                    @if($registration->attendance->feedback_comment)
                                                    <div class="max-w-xs">
                                                        <p class="text-xs text-logo-forest/70 truncate" title="{{ $registration->attendance->feedback_comment }}">
                                                            {{ Str::limit($registration->attendance->feedback_comment, 30) }}
                                                        </p>
                                                        <button onclick="showFeedbackModal('{{ $registration->attendance->feedback_comment }}')" 
                                                            class="text-xs text-logo-teal hover:text-logo-green mt-1">
                                                            Voir plus
                                                        </button>
                                                    </div>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-sm text-logo-forest/60">Aucun feedback</span>
                                            @endif
                                        </td>
                                        <td class="py-4">
                                            <div class="flex items-center space-x-2">
                                                <!-- Voir Inscription Button -->
                                                <a href="{{ route('attendances.show', $registration) }}" 
                                                   class="flex items-center gap-1 px-3 py-2 bg-logo-teal/20 text-logo-forest rounded-lg hover:bg-logo-teal/30 transition-colors text-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    Détails
                                                </a>
                                                
                                                @if($registration->canCheckIn() && !$registration->attendance)
                                                <form action="{{ route('attendances.check-in', $registration) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="flex items-center gap-1 px-3 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-colors text-sm">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        Check-in
                                                    </button>
                                                </form>
                                                @endif
                                                
                                                @if($registration->attendance && !$registration->attendance->check_out_time)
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

    <!-- Feedback Comment Modal -->
    <div id="feedbackCommentModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
            <div class="p-6">
                <h3 class="text-xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent mb-4">
                    💬 Commentaire Feedback
                </h3>
                <p id="feedbackCommentContent" class="text-logo-forest/70 whitespace-pre-wrap bg-logo-forest/5 rounded-xl p-4"></p>
                <div class="mt-6 text-center">
                    <button onclick="closeFeedbackCommentModal()" class="px-6 py-2 bg-logo-forest/10 text-logo-forest rounded-xl hover:bg-logo-forest/20 transition">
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

        // Feedback comment modal functions
        function showFeedbackModal(comment) {
            document.getElementById('feedbackCommentContent').textContent = comment;
            document.getElementById('feedbackCommentModal').classList.remove('hidden');
        }

        function closeFeedbackCommentModal() {
            document.getElementById('feedbackCommentModal').classList.add('hidden');
        }

        // Close modals on backdrop click
        document.getElementById('notesModal').addEventListener('click', function(e) {
            if (e.target === this) closeNotesModal();
        });

        document.getElementById('feedbackCommentModal').addEventListener('click', function(e) {
            if (e.target === this) closeFeedbackCommentModal();
        });

        // Auto-submit form when filters change (optional)
        document.querySelectorAll('select[name="event_id"], select[name="status"], select[name="attendance_status"]').forEach(select => {
            select.addEventListener('change', function() {
                this.form.submit();
            });
        });
    

</script>

</x-registrations-layout>