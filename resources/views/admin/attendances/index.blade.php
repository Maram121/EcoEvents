<!-- attendance index for admin -->
@extends('admin.layouts.app')

@section('title', 'Gestion des Présences')
@section('page-title', 'Gestion des Présences')
@section('page-description', 'Suivi et gestion de la présence aux événements')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
        <div class="flex items-center space-x-4">
            <!-- Event Filter -->
          
            <!-- Statistics Badge -->
            @if($eventId)
            <div class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                {{ $registrations->total() }} inscriptions
            </div>
            @endif
        </div>
        
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.attendances.statistics', ['event_id' => $eventId]) }}" 
               class="flex items-center space-x-2 px-4 py-2 bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <span>Statistiques</span>
            </a>
        </div>
    </div>

    <!-- Enhanced Filters Section -->
<div class="glass-effect rounded-xl p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Filtres avancés</h3>
    
    <form method="GET" action="{{ route('admin.attendances.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Event Filter -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Événement</label>
            <select name="event_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                <option value="">Tous les événements</option>
                @foreach($events as $event)
                    <option value="{{ $event->id }}" {{ $eventId == $event->id ? 'selected' : '' }}>
                        {{ $event->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Status Filter -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Statut inscription</label>
            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                <option value="">Tous les statuts</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
            </select>
        </div>

        <!-- Attendance Status Filter -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Présence</label>
            <select name="attendance_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                <option value="">Tous</option>
                <option value="present" {{ request('attendance_status') == 'present' ? 'selected' : '' }}>Présent</option>
                <option value="absent" {{ request('attendance_status') == 'absent' ? 'selected' : '' }}>Absent</option>
                <option value="checked_out" {{ request('attendance_status') == 'checked_out' ? 'selected' : '' }}>Check-out fait</option>
            </select>
        </div>

        <!-- Search -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Nom, email, événement..."
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
        </div>

        <!-- Action Buttons -->
        <div class="md:col-span-2 lg:col-span-4 flex gap-3">
            <button type="submit" class="flex-1 bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition font-medium">
                Appliquer les filtres
            </button>
            <a href="{{ route('admin.attendances.index') }}" class="flex-1 bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition text-center font-medium">
                Réinitialiser
            </a>
        </div>
    </form>
</div>

    <!-- Bulk Actions -->
    <div class="glass-effect rounded-xl p-6">
        <form id="bulkCheckinForm" action="{{ route('admin.attendances.bulk-checkin') }}" method="POST">
            @csrf
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Actions groupées</h3>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Check-in sélectionnés</span>
                </button>
            </div>
        </form>
    </div>


    

    <!-- Registrations Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="w-12 px-4 py-3">
                            <input type="checkbox" id="selectAll" class="rounded border-gray-300">
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Participant</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Événement</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes Inscription</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Présence</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Feedback</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($registrations as $registration)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-4">
                            @if($registration->canCheckIn())
                            <input type="checkbox" name="registration_ids[]" value="{{ $registration->id }}" 
                                   class="registration-checkbox rounded border-gray-300">
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                    {{ strtoupper(substr($registration->user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $registration->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $registration->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <p class="text-sm font-medium text-gray-900">{{ $registration->event->title }}</p>
                            <p class="text-sm text-gray-500">{{ $registration->event->date->format('d/m/Y H:i') }}</p>
                        </td>
                        <td class="px-4 py-4">
                            @if($registration->notes)
                                <div class="max-w-xs">
                                    <p class="text-sm text-gray-700 truncate" title="{{ $registration->notes }}">
                                        {{ Str::limit($registration->notes, 50) }}
                                    </p>
                                    <button onclick="showNotesModal('{{ $registration->notes }}')" 
                                            class="text-xs text-blue-600 hover:text-blue-800 mt-1">
                                        Voir plus
                                    </button>
                                </div>
                            @else
                                <span class="text-sm text-gray-400">Aucune note</span>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                @if($registration->status === 'confirmed') bg-green-100 text-green-800
                                @elseif($registration->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($registration->status === 'checked_in') bg-blue-100 text-blue-800
                                @elseif($registration->status === 'cancelled') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($registration->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-4">
                            @if($registration->attendance)
                            <div class="space-y-1">
                                <div class="flex items-center space-x-2 text-sm">
                                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span class="text-gray-600">Check-in: {{ $registration->attendance->check_in_time?->format('H:i') }}</span>
                                </div>
                                @if($registration->attendance->check_out_time)
                                <div class="flex items-center space-x-2 text-sm">
                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span class="text-gray-600">Check-out: {{ $registration->attendance->check_out_time->format('H:i') }}</span>
                                </div>
                                @endif
                            </div>
                            @else
                            <span class="text-sm text-gray-500">Non présent</span>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            @if($registration->attendance && $registration->attendance->feedback_rating)
                            <div class="space-y-2">
                                <div class="flex items-center space-x-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $registration->attendance->feedback_rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                        </svg>
                                    @endfor
                                    <span class="text-xs text-gray-600 ml-1">({{ $registration->attendance->feedback_rating }}/5)</span>
                                </div>
                                @if($registration->attendance->feedback_comment)
                                <div class="max-w-xs">
                                    <p class="text-xs text-gray-700 truncate" title="{{ $registration->attendance->feedback_comment }}">
                                        {{ Str::limit($registration->attendance->feedback_comment, 40) }}
                                    </p>
                                    <button onclick="showFeedbackModal('{{ $registration->attendance->feedback_comment }}')" 
                                            class="text-xs text-purple-600 hover:text-purple-800 mt-1">
                                        Voir commentaire
                                    </button>
                                </div>
                                @endif
                            </div>
                            @else
                            <span class="text-sm text-gray-500">Aucun feedback</span>
                            @endif
                        </td>
                      <!-- In the table row, add this column or modify existing actions -->
<!-- In the table row, update the actions column -->
<td class="px-4 py-4">
    <div class="flex items-center space-x-2">
        <!-- Registration Details Button with highlight parameter -->
        <a href="{{ route('admin.registrations.show', $registration) }}?highlight=true" 
           class="px-3 py-1 bg-orange-500 text-white rounded text-sm hover:bg-orange-400 transition flex items-center space-x-1"
           title="Voir les détails de l'inscription">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span>Inscription</span>
        </a>
        
        @if($registration->canCheckIn() && !$registration->attendance)
        <form action="{{ route('admin.registrations.check-in', $registration) }}" method="POST">
            @csrf
            <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded text-sm hover:bg-green-700 transition">
                Check-in
            </button>
        </form>
        @endif
        
        @if($registration->attendance && !$registration->attendance->check_out_time)
        <form action="{{ route('admin.registrations.check-out', $registration) }}" method="POST">
            @csrf
            <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded text-sm hover:bg-blue-700 transition">
                Check-out
            </button>
        </form>
        @endif
    </div>
</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p>Aucune inscription trouvée</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($registrations->hasPages())
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
            {{ $registrations->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Notes Modal -->
<div id="notesModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Notes d'Inscription</h3>
            <p id="notesContent" class="text-gray-700 whitespace-pre-wrap"></p>
            <div class="mt-6 text-center">
                <button onclick="closeNotesModal()" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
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
            <h3 class="text-xl font-bold text-gray-900 mb-4">Commentaire Feedback</h3>
            <p id="feedbackCommentContent" class="text-gray-700 whitespace-pre-wrap"></p>
            <div class="mt-6 text-center">
                <button onclick="closeFeedbackCommentModal()" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                    Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Feedback Edit Modal (existing) -->
<div id="feedbackModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Modifier le Feedback</h3>
            <form id="feedbackForm" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Note</label>
                        <div class="flex space-x-1" id="ratingStars">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" class="text-2xl rating-star" data-rating="{{ $i }}">☆</button>
                            @endfor
                        </div>
                        <input type="hidden" name="feedback_rating" id="feedback_rating" value="0" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Commentaire</label>
                        <textarea name="feedback_comment" id="feedback_comment" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Commentaire optionnel..."></textarea>
                    </div>
                </div>
                
                <div class="flex space-x-3 mt-6">
                    <button type="button" onclick="closeFeedbackModal()" class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
                        Annuler
                    </button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:shadow-lg transition font-medium">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

    // Smooth scroll to specific attendance when coming from registration
document.addEventListener('DOMContentLoaded', function() {
    // Check if URL has a hash (like #attendance-123)
    if (window.location.hash) {
        const targetElement = document.querySelector(window.location.hash);
        if (targetElement) {
            setTimeout(() => {
                targetElement.scrollIntoView({ 
                    behavior: 'smooth',
                    block: 'center'
                });
                
                // Add highlight effect
                targetElement.style.transition = 'all 0.3s ease';
                targetElement.style.boxShadow = '0 0 0 3px rgba(14, 165, 233, 0.5)';
                targetElement.style.backgroundColor = 'rgba(14, 165, 233, 0.1)';
                
                setTimeout(() => {
                    targetElement.style.boxShadow = '';
                    targetElement.style.backgroundColor = '';
                }, 3000);
            }, 500);
        }
    }
});

let currentRegistrationId = null;

// Bulk selection
document.getElementById('selectAll').addEventListener('change', function(e) {
    const checkboxes = document.querySelectorAll('.registration-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = e.target.checked;
    });
});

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

// Feedback edit modal functions
function openFeedbackModal(registrationId, currentRating, currentComment) {
    currentRegistrationId = registrationId;
    const form = document.getElementById('feedbackForm');
    form.action = `/admin/registrations/${registrationId}/feedback`;
    
    // Set current values
    setRating(currentRating);
    document.getElementById('feedback_comment').value = currentComment;
    
    document.getElementById('feedbackModal').classList.remove('hidden');
}

function closeFeedbackModal() {
    document.getElementById('feedbackModal').classList.add('hidden');
    currentRegistrationId = null;
}

function setRating(rating) {
    document.getElementById('feedback_rating').value = rating;
    const stars = document.querySelectorAll('.rating-star');
    stars.forEach((star, index) => {
        star.textContent = index < rating ? '★' : '☆';
        star.className = `text-2xl rating-star ${index < rating ? 'text-yellow-400' : 'text-gray-300'}`;
    });
}

// Star rating interaction
document.querySelectorAll('.rating-star').forEach(star => {
    star.addEventListener('click', function() {
        const rating = parseInt(this.getAttribute('data-rating'));
        setRating(rating);
    });
});

// Close modals on backdrop click
document.getElementById('notesModal').addEventListener('click', function(e) {
    if (e.target === this) closeNotesModal();
});

document.getElementById('feedbackCommentModal').addEventListener('click', function(e) {
    if (e.target === this) closeFeedbackCommentModal();
});

document.getElementById('feedbackModal').addEventListener('click', function(e) {
    if (e.target === this) closeFeedbackModal();
});



document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const highlightId = urlParams.get('highlight');
    
    if (highlightId) {
        // Find the row with the matching attendance ID
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const checkinBtn = row.querySelector('form[action*="check-in"]');
            if (checkinBtn) {
                const registrationId = checkinBtn.getAttribute('action').split('/').filter(Boolean).pop();
                if (registrationId == highlightId) {
                    setTimeout(() => {
                        row.scrollIntoView({ 
                            behavior: 'smooth',
                            block: 'center'
                        });
                        
                        // Add highlight effect
                        row.style.transition = 'all 0.3s ease';
                        row.style.boxShadow = '0 0 0 3px rgba(147, 51, 234, 0.5)';
                        row.style.backgroundColor = 'rgba(147, 51, 234, 0.1)';
                        
                        setTimeout(() => {
                            row.style.boxShadow = '';
                            row.style.backgroundColor = '';
                        }, 3000);
                    }, 500);
                }
            }
        });
    }
});


</script>
@endsection