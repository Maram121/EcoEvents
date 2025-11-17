<x-registrations-layout>
    <div class="min-h-screen py-12 relative overflow-hidden">
        <!-- Background -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute w-80 h-80 bg-gradient-to-br from-logo-green/15 to-logo-teal/15 rounded-full blur-3xl animate-float-slow" style="top: 15%; left: -5%;"></div>
            <div class="absolute w-60 h-60 bg-gradient-to-br from-logo-teal/10 to-logo-forest/10 rounded-full blur-2xl animate-float-reverse" style="top: 65%; right: -3%;"></div>
        </div>

        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <!-- Header -->
            <div class="glass-card rounded-3xl p-8 mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                            📊 Mon Historique de Présence
                        </h1>
                        <p class="text-logo-forest/70 mt-2">
                            Consultez votre participation aux événements et donnez votre feedback
                        </p>
                    </div>
                                        <div class="flex gap-4 flex-col">

                    <a href="{{ route('registrations.my-registrations') }}" 
                       class="flex items-center gap-2 px-4 py-2 bg-logo-green/20 text-logo-forest rounded-xl hover:bg-logo-green/30 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Mes inscriptions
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
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                            <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>Check-in</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                        </select>
                    </div>

                    <!-- Attendance Status Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-logo-forest mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Participation
                        </label>
                        <select name="attendance_status" class="w-full px-4 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/50 focus:border-logo-green/30 transition-all duration-300 bg-white/50">
                            <option value="">Tous</option>
                            <option value="present" {{ request('attendance_status') == 'present' ? 'selected' : '' }}>Présent</option>
                            <option value="absent" {{ request('attendance_status') == 'absent' ? 'selected' : '' }}>Absent</option>
                        </select>
                    </div>

                    <!-- Feedback Status Filter -->
                    <div>
                        <label class="block text-sm font-semibold text-logo-forest mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                            Feedback
                        </label>
                        <select name="feedback_status" class="w-full px-4 py-3 rounded-2xl glass-effect border-2 border-logo-forest/10 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/50 focus:border-logo-green/30 transition-all duration-300 bg-white/50">
                            <option value="">Tous</option>
                            <option value="with_feedback" {{ request('feedback_status') == 'with_feedback' ? 'selected' : '' }}>Avec feedback</option>
                            <option value="without_feedback" {{ request('feedback_status') == 'without_feedback' ? 'selected' : '' }}>Sans feedback</option>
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
                        <a href="{{ route('my-attendance') }}" 
                           class="flex-1 px-6 py-3 bg-logo-forest/10 text-logo-forest rounded-xl hover:bg-logo-forest/20 transition-all duration-300 text-center font-medium flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Réinitialiser
                        </a>
                    </div>

                    <!-- Active Filters Badges -->
                    @if(request()->anyFilled(['status', 'attendance_status', 'feedback_status', 'search']))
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
                            @if(request('attendance_status'))
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-800">
                                    Participation: {{ ucfirst(request('attendance_status')) }}
                                    <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except(['attendance_status', 'page']))) }}" class="ml-1 hover:text-blue-900">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </a>
                                </span>
                            @endif
                            @if(request('feedback_status'))
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs bg-purple-100 text-purple-800">
                                    Feedback: {{ request('feedback_status') == 'with_feedback' ? 'Avec' : 'Sans' }}
                                    <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except(['feedback_status', 'page']))) }}" class="ml-1 hover:text-purple-900">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </a>
                                </span>
                            @endif
                            @if(request('search'))
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs bg-green-100 text-green-800">
                                    Recherche: "{{ request('search') }}"
                                    <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except(['search', 'page']))) }}" class="ml-1 hover:text-green-900">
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
                        <div class="text-2xl font-bold text-green-600">{{ $presentCount ?? 0 }}</div>
                        <div class="text-sm text-green-700 font-medium">Participations</div>
                    </div>
                    <div class="p-4 bg-yellow-50 rounded-xl border border-yellow-200">
                        <div class="text-2xl font-bold text-yellow-600">{{ $withFeedbackCount ?? 0 }}</div>
                        <div class="text-sm text-yellow-700 font-medium">Avec feedback</div>
                    </div>
                    <div class="p-4 bg-purple-50 rounded-xl border border-purple-200">
                        <div class="text-2xl font-bold text-purple-600">{{ $withoutFeedbackCount ?? 0 }}</div>
                        <div class="text-sm text-purple-700 font-medium">Sans feedback</div>
                    </div>
                </div>
            </div>

            <!-- Attendance List -->
            @if($registrations->count() > 0)
            <div class="grid grid-cols-1 gap-6" id="attendances-container">
                @foreach($registrations as $registration)
                <div id="attendance-{{ $registration->id }}" 
                     class="glass-card rounded-2xl p-6 hover:shadow-lg transition-all duration-300 attendance-card">
                    <div class="flex flex-col lg:flex-row justify-between gap-6">
                        <!-- Event Info -->
                        <div class="flex-1">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <h3 class="text-xl font-bold text-logo-forest">{{ $registration->event->title }}</h3>
                                    <!-- Registration link -->
                                    <a href="{{ route('registrations.show', $registration) }}" 
                                       class="flex items-center gap-1 px-3 py-1 bg-logo-green/20 text-logo-forest rounded-lg hover:bg-logo-green/30 transition-colors text-sm">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Voir inscription
                                    </a>
                                </div>
                                <span class="px-3 py-1 rounded-full text-sm font-medium
                                    @if($registration->status === 'checked_in') bg-green-100 text-green-800
                                    @elseif($registration->status === 'confirmed') bg-blue-100 text-blue-800
                                    @elseif($registration->status === 'cancelled') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($registration->status) }}
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div class="flex items-center gap-3 text-logo-forest/70">
                                    <svg class="w-5 h-5 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                                    </svg>
                                    <span>{{ $registration->event->date->format('d M Y - H:i') }}</span>
                                </div>
                                
                                <div class="flex items-center gap-3 text-logo-forest/70">
                                    <svg class="w-5 h-5 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
                                    </svg>
                                    <span>{{ $registration->event->location }}</span>
                                </div>
                            </div>

                            <!-- Attendance Status -->
                            @if($registration->attendance && $registration->attendance->attended)
                            <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                                <div class="flex items-center gap-3 mb-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="font-semibold text-green-800">Vous avez participé à cet événement</span>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="text-green-600">Check-in:</span>
                                        <span class="text-green-800 ml-2">{{ $registration->attendance->check_in_time->format('H:i') }}</span>
                                    </div>
                                    @if($registration->attendance->check_out_time)
                                    <div>
                                        <span class="text-green-600">Check-out:</span>
                                        <span class="text-green-800 ml-2">{{ $registration->attendance->check_out_time->format('H:i') }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @else
                            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                                <div class="flex items-center gap-3">
                                    <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="text-gray-600">Vous n'avez pas participé à cet événement</span>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Feedback Section -->
                        <div class="lg:w-80">
                            @if($registration->attendance && $registration->attendance->attended)
                                @if($registration->attendance->hasFeedback())
                                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                                    <div class="flex justify-between items-start mb-3">
                                        <h4 class="font-semibold text-blue-800">Votre feedback</h4>
                                        <button type="button" 
                                                onclick="toggleEditMode('{{ $registration->id }}')"
                                                class="flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs hover:bg-blue-200 transition">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Modifier
                                        </button>
                                    </div>
                                    
                                    <!-- Display Mode -->
                                    <div id="display-mode-{{ $registration->id }}">
                                        <div class="flex items-center gap-1 mb-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-5 h-5 {{ $i <= $registration->attendance->feedback_rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                        @if($registration->attendance->feedback_comment)
                                        <p class="text-sm text-blue-700 whitespace-pre-wrap">{{ $registration->attendance->feedback_comment }}</p>
                                        @else
                                        <p class="text-sm text-blue-600 italic">Aucun commentaire</p>
                                        @endif
                                    </div>

                                    <!-- Edit Mode (Hidden by default) -->
                                    <div id="edit-mode-{{ $registration->id }}" class="hidden">
                                        <form action="{{ route('registrations.submit-feedback', $registration) }}" method="POST">
                                            @csrf
                                            <div class="space-y-3">
                                                <div class="flex justify-center space-x-1" id="rating-{{ $registration->id }}">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <button type="button" 
                                                                class="text-2xl user-rating-star {{ $i <= $registration->attendance->feedback_rating ? 'text-yellow-400' : 'text-gray-300' }}" 
                                                                data-rating="{{ $i }}" 
                                                                data-form="{{ $registration->id }}">
                                                            {{ $i <= $registration->attendance->feedback_rating ? '★' : '☆' }}
                                                        </button>
                                                    @endfor
                                                </div>
                                                <input type="hidden" name="feedback_rating" id="feedback_rating_{{ $registration->id }}" value="{{ $registration->attendance->feedback_rating }}" required>
                                                
                                                <textarea name="feedback_comment" rows="3" class="w-full px-3 py-2 border border-blue-300 rounded-lg text-sm" placeholder="Votre commentaire...">{{ $registration->attendance->feedback_comment }}</textarea>
                                                
                                                <div class="flex gap-2">
                                                    <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                                                        Mettre à jour
                                                    </button>
                                                    <button type="button" 
                                                            onclick="toggleEditMode('{{ $registration->id }}')"
                                                            class="flex-1 bg-gray-500 text-white py-2 rounded-lg hover:bg-gray-600 transition text-sm">
                                                        Annuler
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @else
                                <!-- No feedback yet - Show feedback form -->
                                <div class="bg-orange-50 border border-orange-200 rounded-xl p-4">
                                    <h4 class="font-semibold text-orange-800 mb-3">Donnez votre avis</h4>
                                    <form action="{{ route('registrations.submit-feedback', $registration) }}" method="POST">
                                        @csrf
                                        <div class="space-y-3">
                                            <div class="flex justify-center space-x-1" id="rating-{{ $registration->id }}">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <button type="button" class="text-2xl user-rating-star" data-rating="{{ $i }}" data-form="{{ $registration->id }}">☆</button>
                                                @endfor
                                            </div>
                                            <input type="hidden" name="feedback_rating" id="feedback_rating_{{ $registration->id }}" value="0" required>
                                            
                                            <textarea name="feedback_comment" rows="3" class="w-full px-3 py-2 border border-orange-300 rounded-lg text-sm" placeholder="Votre commentaire..."></textarea>
                                            
                                            <button type="submit" class="w-full bg-orange-600 text-white py-2 rounded-lg hover:bg-orange-700 transition text-sm">
                                                Envoyer le feedback
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($registrations->count() > 5)
            <!-- Pagination -->
            <div class="mt-8 glass-card rounded-2xl p-6">
                {{ $registrations->links() }}
            </div>
            @endif
            @else
            <!-- Empty State -->
            <div class="glass-card rounded-2xl p-12 text-center">
                <svg class="w-16 h-16 text-logo-forest/40 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="text-xl font-bold text-logo-forest mb-2">Aucune participation trouvée</h3>
                <p class="text-logo-forest/70 mb-6">Aucune inscription ne correspond aux critères de filtrage.</p>
                <a href="{{ route('my-attendance') }}" 
                   class="inline-flex items-center px-4 py-2 bg-logo-green text-white rounded-lg hover:bg-logo-teal transition">
                    Voir toutes mes participations
                </a>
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

        /* Highlight animation for targeted attendance */
        .attendance-card:target {
            animation: highlight-attendance 2s ease-in-out;
            border: 2px solid #0ea5e9;
        }

        @keyframes highlight-attendance {
            0% {
                background-color: rgba(14, 165, 233, 0.1);
                transform: scale(1);
            }
            50% {
                background-color: rgba(14, 165, 233, 0.2);
                transform: scale(1.02);
            }
            100% {
                background-color: rgba(14, 165, 233, 0.1);
                transform: scale(1);
            }
        }

        /* Enhanced highlight effect */
        .highlighted-attendance {
            animation: pulse-highlight 2s ease-in-out;
            border-left: 4px solid #0ea5e9 !important;
        }

        @keyframes pulse-highlight {
            0% {
                background-color: rgba(14, 165, 233, 0.1);
                transform: translateX(0);
            }
            50% {
                background-color: rgba(14, 165, 233, 0.2);
                transform: translateX(5px);
            }
            100% {
                background-color: rgba(14, 165, 233, 0.1);
                transform: translateX(0);
            }
        }

        /* Ensure smooth scrolling for anchor links */
        html {
            scroll-behavior: smooth;
        }
    </style>

    <script>
        // Auto-submit form when filters change (optional)
        document.querySelectorAll('select[name="status"], select[name="attendance_status"], select[name="feedback_status"]').forEach(select => {
            select.addEventListener('change', function() {
                this.form.submit();
            });
        });

        // Rest of your existing JavaScript functions remain the same
        // (toggleEditMode, initializeRatingStars, etc.)
        document.addEventListener('DOMContentLoaded', function() {
            if (window.location.hash) {
                const targetElement = document.querySelector(window.location.hash);
                if (targetElement) {
                    setTimeout(() => {
                        targetElement.scrollIntoView({ 
                            behavior: 'smooth',
                            block: 'center'
                        });
                        targetElement.classList.add('highlighted-attendance');
                        setTimeout(() => {
                            targetElement.classList.remove('highlighted-attendance');
                        }, 2000);
                    }, 300);
                }
            }

            @foreach($registrations as $registration)
                @if($registration->attendance && $registration->attendance->hasFeedback())
                    initializeRatingStars('{{ $registration->id }}');
                @endif
            @endforeach
        });

        function toggleEditMode(registrationId) {
            const displayMode = document.getElementById('display-mode-' + registrationId);
            const editMode = document.getElementById('edit-mode-' + registrationId);
            
            if (displayMode.classList.contains('hidden')) {
                displayMode.classList.remove('hidden');
                editMode.classList.add('hidden');
            } else {
                displayMode.classList.add('hidden');
                editMode.classList.remove('hidden');
                initializeRatingStars(registrationId);
            }
        }

        function initializeRatingStars(formId) {
            const stars = document.querySelectorAll(`[data-form="${formId}"]`);
            const currentRating = document.getElementById(`feedback_rating_${formId}`).value;
            
            stars.forEach((star, index) => {
                const rating = parseInt(star.getAttribute('data-rating'));
                star.textContent = rating <= currentRating ? '★' : '☆';
                star.className = `text-2xl user-rating-star ${rating <= currentRating ? 'text-yellow-400' : 'text-gray-300'}`;
            });
        }

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('user-rating-star')) {
                const rating = parseInt(e.target.getAttribute('data-rating'));
                const formId = e.target.getAttribute('data-form');
                const stars = document.querySelectorAll(`[data-form="${formId}"]`);
                
                stars.forEach((star, index) => {
                    const starRating = parseInt(star.getAttribute('data-rating'));
                    star.textContent = starRating <= rating ? '★' : '☆';
                    star.className = `text-2xl user-rating-star ${starRating <= rating ? 'text-yellow-400' : 'text-gray-300'}`;
                });
                
                document.getElementById(`feedback_rating_${formId}`).value = rating;
            }
        });

        function scrollToAttendance(attendanceId) {
            const element = document.getElementById('attendance-' + attendanceId);
            if (element) {
                element.scrollIntoView({ 
                    behavior: 'smooth',
                    block: 'center'
                });
                element.style.transition = 'all 0.3s ease';
                element.style.boxShadow = '0 0 0 3px rgba(14, 165, 233, 0.5)';
                setTimeout(() => {
                    element.style.boxShadow = '';
                }, 2000);
            }
        }
    </script>
</x-registrations-layout>