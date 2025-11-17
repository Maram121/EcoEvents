@extends('admin.layouts.app')

@section('title', 'Gestion des Événements')
@section('page-title', 'Gestion des Événements')
@section('page-description', 'Modérer et gérer les événements')

@section('content')
<div class="space-y-8">
    <!-- Header avec statistiques -->
    <div class="bg-gradient-to-r from-white to-gray-50 rounded-2xl shadow-lg border border-gray-100 p-8">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Gestion des Événements</h1>
                <p class="text-gray-600">Modérez et gérez tous les événements de la plateforme</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Event::count() }}</p>
                    <p class="text-sm text-gray-600">Événements total</p>
                </div>
                <div class="w-px h-12 bg-gray-200"></div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-yellow-600">{{ \App\Models\Event::where('status', 'pending')->count() }}</p>
                    <p class="text-sm text-gray-600">En attente</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres améliorés -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.events.index') }}" 
               class="group flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium transition-all duration-200 {{ !request('status') ? 'bg-blue-500 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                Tous ({{ \App\Models\Event::count() }})
            </a>
            <a href="{{ route('admin.events.index') }}?status=pending" 
               class="group flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request('status') == 'pending' ? 'bg-yellow-500 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                En attente ({{ \App\Models\Event::where('status', 'pending')->count() }})
            </a>
            <a href="{{ route('admin.events.index') }}?status=published" 
               class="group flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request('status') == 'published' ? 'bg-green-500 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Publiés ({{ \App\Models\Event::where('status', 'published')->count() }})
            </a>
            <a href="{{ route('admin.events.index') }}?status=rejected" 
               class="group flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request('status') == 'rejected' ? 'bg-red-500 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Rejetés ({{ \App\Models\Event::where('status', 'rejected')->count() }})
            </a>
            <a href="{{ route('admin.events.index') }}?status=cancelled" 
               class="group flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request('status') == 'cancelled' ? 'bg-gray-500 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Annulés ({{ \App\Models\Event::where('status', 'cancelled')->count() }})
            </a>
            <a href="{{ route('admin.events.index') }}?status=completed" 
               class="group flex items-center gap-2 px-4 py-2.5 rounded-xl font-medium transition-all duration-200 {{ request('status') == 'completed' ? 'bg-blue-500 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Terminés ({{ \App\Models\Event::where('status', 'completed')->count() }})
            </a>
        </div>
    </div>

    <!-- Liste des événements -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        @if($events->isEmpty())
        <div class="text-center py-16">
            <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun événement trouvé</h3>
            <p class="text-gray-600 max-w-md mx-auto">Aucun événement ne correspond aux critères de filtrage sélectionnés.</p>
        </div>
        @else
        <div class="divide-y divide-gray-100">
            @foreach($events as $event)
            <div class="p-6 hover:bg-gray-50 transition-all duration-200 group">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <!-- Informations de l'événement -->
                    <div class="flex items-start gap-4 flex-1 min-w-0">
                        <div class="flex-shrink-0">
                            @if($event->image)
                                <img class="h-20 w-20 rounded-xl object-cover shadow-md" src="{{ $event->image_url }}" alt="{{ $event->title }}">
                            @else
                                <div class="h-20 w-20 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center shadow-md">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-lg font-semibold text-gray-900 truncate group-hover:text-blue-600 transition-colors">{{ $event->title }}</h4>
                                    <div class="flex flex-wrap items-center gap-4 mt-2 text-sm text-gray-600">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            </svg>
                                            {{ $event->location }}
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            {{ $event->date->format('d/m/Y H:i') }}
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            {{ $event->user->name }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-2">{{ $event->created_at->diffForHumans() }}</p>
                                </div>
                                
                                <!-- Badge de statut -->
                                <div class="flex-shrink-0">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-medium
                                        @if($event->status === 'published') bg-green-100 text-green-800 border border-green-200
                                        @elseif($event->status === 'pending') bg-yellow-100 text-yellow-800 border border-yellow-200
                                        @elseif($event->status === 'rejected') bg-red-100 text-red-800 border border-red-200
                                        @elseif($event->status === 'cancelled') bg-gray-100 text-gray-800 border border-gray-200
                                        @elseif($event->status === 'completed') bg-blue-100 text-blue-800 border border-blue-200
                                        @else bg-gray-100 text-gray-800 border border-gray-200
                                        @endif">
                                        <span class="w-1.5 h-1.5 rounded-full
                                            @if($event->status === 'published') bg-green-500
                                            @elseif($event->status === 'pending') bg-yellow-500
                                            @elseif($event->status === 'rejected') bg-red-500
                                            @elseif($event->status === 'cancelled') bg-gray-500
                                            @elseif($event->status === 'completed') bg-blue-500
                                            @else bg-gray-500
                                            @endif">
                                        </span>
                                        @if($event->status === 'published') Publié
                                        @elseif($event->status === 'pending') En attente
                                        @elseif($event->status === 'rejected') Rejeté
                                        @elseif($event->status === 'cancelled') Annulé
                                        @elseif($event->status === 'completed') Terminé
                                        @else {{ $event->status }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <!-- Actions conditionnelles pour événements en attente -->
                        @if($event->status === 'pending')
                        <form action="{{ route('admin.events.approve', $event) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="group/btn flex items-center gap-1.5 bg-green-500 text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-green-600 transition-all duration-200 shadow-sm hover:shadow-md" title="Approuver">
                                <svg class="w-4 h-4 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Approuver
                            </button>
                        </form>
                        <button onclick="showRejectModal({{ $event->id }})" class="group/btn flex items-center gap-1.5 bg-red-500 text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-red-600 transition-all duration-200 shadow-sm hover:shadow-md" title="Rejeter">
                            <svg class="w-4 h-4 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Rejeter
                        </button>
                        @endif

                        <!-- Menu déroulant statut rapide -->
                        <div class="relative">
                            <button onclick="toggleQuickStatus({{ $event->id }})" class="group/btn flex items-center gap-1.5 bg-blue-500 text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-blue-600 transition-all duration-200 shadow-sm hover:shadow-md" title="Changer statut">
                                <svg class="w-4 h-4 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Statut
                            </button>
                            <div id="quickStatus-{{ $event->id }}" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-200 hidden z-20 overflow-hidden">
                                <form action="{{ route('admin.events.update-status', $event) }}" method="POST" class="p-2 space-y-1">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="status" value="draft" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">📝 Brouillon</button>
                                    <button type="submit" name="status" value="pending" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">⏳ En attente</button>
                                    <button type="submit" name="status" value="published" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">✅ Publié</button>
                                    <button type="submit" name="status" value="rejected" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">❌ Rejeté</button>
                                    <button type="submit" name="status" value="cancelled" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">🚫 Annulé</button>
                                    <button type="submit" name="status" value="completed" class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">🏁 Terminé</button>
                                </form>
                            </div>
                        </div>

                        <!-- Actions standard -->
                        <div class="flex items-center gap-1">
                            <a href="{{ route('admin.events.show', $event) }}" 
                               class="group/btn flex items-center gap-1.5 bg-gray-500 text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-gray-600 transition-all duration-200 shadow-sm hover:shadow-md" title="Voir détails">
                                <svg class="w-4 h-4 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Détails
                            </a>
                            <a href="{{ route('admin.events.edit', $event) }}" 
                               class="group/btn flex items-center gap-1.5 bg-yellow-500 text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-yellow-600 transition-all duration-200 shadow-sm hover:shadow-md" title="Modifier">
                                <svg class="w-4 h-4 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Modifier
                            </a>
                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="group/btn flex items-center gap-1.5 bg-red-500 text-white px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-red-600 transition-all duration-200 shadow-sm hover:shadow-md" title="Supprimer">
                                    <svg class="w-4 h-4 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($events->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
            <div class="flex justify-between items-center">
                <p class="text-sm text-gray-700">
                    Affichage de {{ $events->firstItem() }} à {{ $events->lastItem() }} sur {{ $events->total() }} résultats
                </p>
                {{ $events->links() }}
            </div>
        </div>
        @endif
        @endif
    </div>
</div>

<!-- Modal de rejet amélioré -->
<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-auto transform transition-all duration-300 scale-95 opacity-0" id="rejectModalContent">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-2 bg-red-100 rounded-lg">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Rejeter l'événement</h3>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <input type="hidden" name="status" value="rejected">
                <div class="mb-6">
                    <label for="reason" class="block text-sm font-medium text-gray-700 mb-3">Raison du rejet</label>
                    <textarea id="reason" name="rejection_reason" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200 resize-none" placeholder="Expliquez pourquoi vous rejetez cet événement..." required></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="hideRejectModal()" class="px-6 py-2.5 text-gray-600 hover:text-gray-800 font-medium rounded-xl hover:bg-gray-100 transition-all duration-200">
                        Annuler
                    </button>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-red-500 to-red-600 text-white font-medium rounded-xl hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        Confirmer le rejet
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentEventId = null;

function showRejectModal(eventId) {
    currentEventId = eventId;
    const modal = document.getElementById('rejectModal');
    const content = document.getElementById('rejectModalContent');
    
    const form = document.getElementById('rejectForm');
    form.action = `/admin/events/${eventId}/reject`;
    
    modal.classList.remove('hidden');
    
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function hideRejectModal() {
    const modal = document.getElementById('rejectModal');
    const content = document.getElementById('rejectModalContent');
    
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
        document.getElementById('reason').value = '';
    }, 200);
}

function toggleQuickStatus(eventId) {
    const menu = document.getElementById(`quickStatus-${eventId}`);
    menu.classList.toggle('hidden');
}

// Gérer la soumission du formulaire de rejet - VERSION SIMPLIFIÉE
document.getElementById('rejectForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitButton = this.querySelector('button[type="submit"]');
    const reason = document.getElementById('reason').value;
    
    if (!reason.trim()) {
        alert('Veuillez saisir une raison de rejet');
        return;
    }
    
    // Désactiver le bouton
    submitButton.disabled = true;
    submitButton.innerHTML = 'Traitement...';
    
    // Créer un formulaire caché pour la soumission classique
    const hiddenForm = document.createElement('form');
    hiddenForm.method = 'POST';
    hiddenForm.action = this.action;
    hiddenForm.style.display = 'none';
    
    // Ajouter les champs nécessaires
    const csrfField = document.createElement('input');
    csrfField.type = 'hidden';
    csrfField.name = '_token';
    csrfField.value = '{{ csrf_token() }}';
    hiddenForm.appendChild(csrfField);
    
    const reasonField = document.createElement('input');
    reasonField.type = 'hidden';
    reasonField.name = 'rejection_reason';
    reasonField.value = reason;
    hiddenForm.appendChild(reasonField);
    
    // Ajouter au document et soumettre
    document.body.appendChild(hiddenForm);
    hiddenForm.submit();
});

// Fermer les menus en cliquant à l'extérieur
document.addEventListener('click', function(e) {
    document.querySelectorAll('[id^="quickStatus-"]').forEach(menu => {
        if (!menu.contains(e.target) && !e.target.closest('button[onclick^="toggleQuickStatus"]')) {
            menu.classList.add('hidden');
        }
    });
    
    const rejectModal = document.getElementById('rejectModal');
    if (e.target.id === 'rejectModal') {
        hideRejectModal();
    }
});

// Fermer avec la touche Échap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideRejectModal();
        document.querySelectorAll('[id^="quickStatus-"]').forEach(menu => {
            menu.classList.add('hidden');
        });
    }
});
</script>
@endsection