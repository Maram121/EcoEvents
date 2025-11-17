@extends('admin.layouts.app')

@section('title', 'Détails de l\'Inscription')
@section('page-title', 'Détails de l\'Inscription')
@section('page-description', 'Informations complètes de l\'inscription')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">




<!-- Header Actions -->
<div class="flex items-center justify-between">
    <a href="{{ route('admin.registrations.index') }}" class="flex items-center space-x-2 text-gray-600 hover:text-green-600 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span class="font-medium">Retour à la liste</span>
    </a>
    
    <div class="flex items-center space-x-3">
        <!-- Attendance Navigation Button -->
        @if($registration->attendance)
        <a href="{{ route('admin.attendances.index') }}?event_id={{ $registration->event_id }}&search={{ $registration->user->name }}&highlight={{ $registration->attendance->id }}" 
           class="flex items-center space-x-2 px-4 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition transform hover:scale-105 font-medium">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <span>Voir la présence</span>
        </a>
        @else
        <!-- If no attendance, still show button but filter by event -->
        <a href="{{ route('admin.attendances.index') }}?event_id={{ $registration->event_id }}&search={{ $registration->user->name }}" 
           class="flex items-center space-x-2 px-4 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-400 transition transform hover:scale-105 font-medium">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <span>Gérer présence</span>
        </a>
        @endif
        
        <a href="{{ route('admin.registrations.edit', $registration) }}" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-600 text-white rounded-lg hover:shadow-lg transition transform hover:scale-105 font-medium">
            Modifier
        </a>
        <button onclick="confirmDelete({{ $registration->id }}, 'registration')" class="px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:shadow-lg transition transform hover:scale-105 font-medium">
            Supprimer
        </button>
    </div>
</div>

    <!-- Registration Details -->
    <div class="glass-effect rounded-xl overflow-hidden shadow-lg">
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-6">
            <div class="flex items-center justify-between text-white">
                <div>
                    <h2 class="text-2xl font-bold">Inscription #{{ $registration->id }}</h2>
                    <p class="text-green-100 mt-1">Créée le {{ $registration->created_at->format('d/m/Y à H:i') }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold">
                        {{ $registration->status }}
                    </span>
                    @if($registration->attendance)
                    <span class="px-3 py-1 bg-green-500 text-white rounded-full text-xs font-semibold flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Présence enregistrée</span>
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="p-8 space-y-8">
            <!-- Participant Information -->
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Informations du Participant
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">ID Utilisateur</p>
                        <p class="text-xl font-bold text-gray-800">{{ $registration->user_id }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Nom du Participant</p>
                        <p class="text-xl font-bold text-gray-800">{{ $registration->user->name }}</p>
                    </div>
                </div>
                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Email</p>
                    <p class="text-lg font-medium text-gray-800">{{ $registration->user->email }}</p>
                </div>
            </div>

            <!-- Event Information -->
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Informations de l'Événement
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-4 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">ID Événement</p>
                        <p class="text-xl font-bold text-gray-800">{{ $registration->event_id }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Nom de l'Événement</p>
                        <p class="text-xl font-bold text-gray-800">{{ $registration->event->title }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Date de l'événement</p>
                        <p class="text-lg font-medium text-gray-800">{{ $registration->event->date->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Lieu</p>
                        <p class="text-lg font-medium text-gray-800">{{ $registration->event->location }}</p>
                    </div>
                </div>
            </div>

            <!-- Status Information -->
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Statut & Paiement
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-2">Statut de l'inscription</p>
                        <span class="px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-semibold inline-block">
                            {{ $registration->status }}
                        </span>
                    </div>
                    <div class="p-4 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-2">Statut du paiement</p>
                        <span class="px-4 py-2 {{ $registration->payment_status === 'paid' ? 'bg-green-100 text-green-700' : ($registration->payment_status === 'refunded' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }} rounded-full text-sm font-semibold inline-block">
                            {{ $registration->payment_status === 'paid' ? 'Payé' : ($registration->payment_status === 'refunded' ? 'Remboursé' : 'Non payé') }}
                        </span>
                    </div>
                    <div class="p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Date d'inscription</p>
                        <p class="text-lg font-bold text-gray-800">{{ $registration->registration_date?->format('d/m/Y H:i') ?? 'Non définie' }}</p>
                    </div>
                </div>
            </div>

            <!-- Attendance Information -->
            @if($registration->attendance)
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Informations de Présence
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-2">Check-in</p>
                        <p class="text-lg font-bold text-gray-800">
                            {{ $registration->attendance->check_in_time?->format('d/m/Y H:i') ?? 'Non effectué' }}
                        </p>
                    </div>
                    <div class="p-4 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-2">Check-out</p>
                        <p class="text-lg font-bold text-gray-800">
                            {{ $registration->attendance->check_out_time?->format('d/m/Y H:i') ?? 'Non effectué' }}
                        </p>
                    </div>
                </div>
                @if($registration->attendance->feedback_rating)
                <div class="mt-4 p-4 bg-yellow-50 rounded-lg">
                    <p class="text-sm text-gray-600 mb-2">Feedback</p>
                    <div class="flex items-center space-x-1 mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-5 h-5 {{ $i <= $registration->attendance->feedback_rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                            </svg>
                        @endfor
                        <span class="text-sm text-gray-600 ml-2">({{ $registration->attendance->feedback_rating }}/5)</span>
                    </div>
                    @if($registration->attendance->feedback_comment)
                    <p class="text-sm text-gray-700">{{ $registration->attendance->feedback_comment }}</p>
                    @endif
                </div>
                @endif
            </div>
            @endif

            <!-- Notes -->
            @if($registration->notes)
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                    Notes
                </h3>
                <div class="p-4 bg-gradient-to-r from-amber-50 to-orange-50 rounded-lg">
                    <p class="text-gray-700">{{ $registration->notes }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
        <div class="p-6">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 text-center mb-2" id="deleteModalTitle">Confirmer la suppression</h3>
            <p class="text-gray-600 text-center mb-4" id="deleteModalMessage">
                Êtes-vous sûr de vouloir supprimer cette inscription ? Cette action est irréversible.
            </p>
            
            <!-- Cascade Delete Warning -->
            <div id="cascadeWarning" class="hidden bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                <div class="flex items-center space-x-2 text-yellow-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span class="text-sm font-medium">Attention : Cette inscription a des données de présence associées qui seront également supprimées.</span>
                </div>
            </div>
            
            <div class="flex space-x-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
                    Annuler
                </button>
                <button onclick="submitDelete()" class="flex-1 px-4 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:shadow-lg transition font-medium">
                    Supprimer
                </button>
            </div>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
let deleteId = null;
let deleteType = null;
let hasAttendance = {{ $registration->attendance ? 'true' : 'false' }};

function confirmDelete(id, type) {
    deleteId = id;
    deleteType = type;
    
    const modal = document.getElementById('deleteModal');
    const title = document.getElementById('deleteModalTitle');
    const message = document.getElementById('deleteModalMessage');
    const warning = document.getElementById('cascadeWarning');
    
    if (type === 'registration') {
        title.textContent = 'Supprimer l\'inscription';
        if (hasAttendance) {
            message.textContent = 'Êtes-vous sûr de vouloir supprimer cette inscription ?';
            warning.classList.remove('hidden');
        } else {
            message.textContent = 'Êtes-vous sûr de vouloir supprimer cette inscription ? Cette action est irréversible.';
            warning.classList.add('hidden');
        }
    }
    
    modal.classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    deleteId = null;
    deleteType = null;
}

function submitDelete() {
    if (deleteId && deleteType) {
        const form = document.getElementById('deleteForm');
        
        if (deleteType === 'registration') {
            form.action = `/admin/registrations/${deleteId}`;
        }
        
        form.submit();
    }
}

// Add cascade delete parameter if needed
function submitCascadeDelete() {
    if (deleteId && deleteType) {
        const form = document.getElementById('deleteForm');
        
        if (deleteType === 'registration') {
            form.action = `/admin/registrations/${deleteId}?cascade=true`;
        }
        
        form.submit();
    }
}


document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('highlight') === 'true') {
        // Add highlight effect to the main card
        const mainCard = document.querySelector('.glass-effect');
        if (mainCard) {
            mainCard.style.transition = 'all 0.5s ease';
            mainCard.style.boxShadow = '0 0 0 3px rgba(147, 51, 234, 0.5)';
            mainCard.style.backgroundColor = 'rgba(147, 51, 234, 0.05)';
            
            // Remove highlight after 3 seconds
            setTimeout(() => {
                mainCard.style.boxShadow = '';
                mainCard.style.backgroundColor = '';
            }, 3000);
        }
    }
});

</script>

<style>
.glass-effect {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}
</style>
@endsection