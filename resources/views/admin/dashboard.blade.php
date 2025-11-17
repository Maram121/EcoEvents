@extends('admin.layouts.app')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')
@section('page-description', 'Aperçu général du système EcoEvents')

@section('content')
<div class="space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Utilisateurs</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
                </div>
            </div>
        </div>

        <!-- Pending Events -->
        <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">En attente</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_events'] }}</p>
                </div>
            </div>
        </div>

        <!-- Approved Events -->
        <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Approuvés</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['approved_events'] }}</p>
                </div>
            </div>
        </div>

        <!-- Total Resources -->
        <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Ressources</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_resources'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Events Pending Approval -->
    @if($pendingEvents->isNotEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-yellow-200 p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Événements en attente de validation</h3>
            <a href="{{ route('admin.events.index') }}?status=pending"
               class="text-yellow-600 hover:text-yellow-700 text-sm font-medium">
                Voir tout →
            </a>
        </div>
        <div class="space-y-4">
            @foreach($pendingEvents as $event)
            <div class="flex items-center justify-between p-4 border border-yellow-200 rounded-lg hover:bg-yellow-50 transition-colors">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        @if($event->image)
                            <img class="h-12 w-12 rounded-lg object-cover" src="{{ $event->image_url }}" alt="{{ $event->title }}">
                        @else
                            <div class="h-12 w-12 rounded-lg bg-yellow-100 flex items-center justify-center">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $event->title }}</p>
                        <p class="text-sm text-gray-500 truncate">{{ $event->location }} • {{ $event->date->format('d/m/Y H:i') }}</p>
                        <p class="text-xs text-gray-400">Par {{ $event->user->name ?? 'Utilisateur inconnu' }} • {{ $event->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <form action="{{ route('admin.events.approve', $event) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 transition-colors">
                            ✓ Valider
                        </button>
                    </form>
                    <button onclick="showRejectForm({{ $event->id }})" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 transition-colors">
                        ✗ Rejeter
                    </button>
                    <a href="{{ route('admin.events.show', $event) }}"
                       class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                        Voir
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Recent Events -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Événements récents</h3>
            <a href="{{ route('admin.events.index') }}"
               class="text-orange-600 hover:text-orange-700 text-sm font-medium">
                Voir tout →
            </a>
        </div>

        @if($recentEvents->isEmpty())
        <div class="text-center py-8">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun événement</h3>
            <p class="text-gray-500 mb-4">Aucun événement n'a été créé pour le moment.</p>
        </div>
        @else
        <div class="space-y-4">
            @foreach($recentEvents as $event)
            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        @if($event->image)
                            <img class="h-12 w-12 rounded-lg object-cover" src="{{ $event->image_url }}" alt="{{ $event->title }}">
                        @else
                            <div class="h-12 w-12 rounded-lg bg-orange-100 flex items-center justify-center">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $event->title }}</p>
                        <p class="text-sm text-gray-500 truncate">{{ $event->location }} • {{ $event->date->format('d/m/Y H:i') }}</p>
                        <p class="text-xs text-gray-400">Par {{ $event->user->name ?? 'Utilisateur inconnu' }} • Créé {{ $event->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                        @if($event->status === 'published') bg-green-100 text-green-800
                        @elseif($event->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($event->status === 'cancelled') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        @if($event->status === 'published') Approuvé
                        @elseif($event->status === 'pending') En attente
                        @elseif($event->status === 'cancelled') Annulé
                        @else {{ ucfirst($event->status) }}
                        @endif
                    </span>
                    <a href="{{ route('admin.events.show', $event) }}"
                       class="text-orange-600 hover:text-orange-700 text-sm font-medium">
                        Voir
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <!-- Section Tous les Utilisateurs -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-semibold text-gray-900">Tous les Utilisateurs</h3>
        <span class="text-sm text-gray-500">{{ $allUsers->count() }} utilisateurs</span>
    </div>

    @if($allUsers->isEmpty())
    <div class="text-center py-8">
        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun utilisateur</h3>
        <p class="text-gray-500">Aucun utilisateur n'est inscrit pour le moment.</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200">
                    <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Utilisateur</th>
                    <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Rôle</th>
                    <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Événements</th>
                    <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Participations</th>
                    <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Inscription</th>
                    <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($allUsers as $user)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="py-4 px-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-4">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                            @if($user->isAdmin()) bg-purple-100 text-purple-800
                            @elseif($user->isOrganizer()) bg-blue-100 text-blue-800
                            @else bg-green-100 text-green-800
                            @endif">
                            @if($user->isAdmin()) Administrateur
                            @elseif($user->isOrganizer()) Organisateur
                            @else Participant
                            @endif
                        </span>
                    </td>
                    <td class="py-4 px-4">
                        <span class="text-sm text-gray-900 font-medium">{{ $user->events_count }}</span>
                        <span class="text-sm text-gray-500"> créés</span>
                    </td>
                    <td class="py-4 px-4">
                        <span class="text-sm text-gray-900 font-medium">{{ $user->registrations_count }}</span>
                        <span class="text-sm text-gray-500"> inscriptions</span>
                    </td>
                    <td class="py-4 px-4">
                        <p class="text-sm text-gray-900">{{ $user->created_at->format('d/m/Y') }}</p>
                        <p class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</p>
                    </td>
                    <td class="py-4 px-4">
                        <div class="flex space-x-2">
                            <button class="text-blue-600 hover:text-blue-700 text-sm font-medium transition-colors">
                                Voir
                            </button>
                            @if(!$user->isAdmin())
                            <button class="text-green-600 hover:text-green-700 text-sm font-medium transition-colors">
                                Modifier rôle
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
    <!-- Recent Resources -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Ressources récentes</h3>
            <a href="{{ route('admin.resources.index') }}"
               class="text-green-600 hover:text-green-700 text-sm font-medium">
                Voir tout →
            </a>
        </div>

        @if($recentResources->isEmpty())
        <div class="text-center py-8">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune ressource</h3>
            <p class="text-gray-500 mb-4">Commencez par créer votre première ressource.</p>
            <a href="{{ route('admin.resources.create') }}"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Créer une ressource
            </a>
        </div>
        @else
        <div class="space-y-4">
            @foreach($recentResources as $resource)
            <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="flex-shrink-0">
                    @if($resource->category === 'image' && $resource->file_path)
                        <img class="h-12 w-12 rounded-lg object-cover" src="{{ asset('storage/' . $resource->file_path) }}" alt="">
                    @else
                        <div class="h-12 w-12 rounded-lg bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-500 text-sm">
                                @if($resource->category === 'video') 🎥
                                @elseif($resource->category === 'document') 📄
                                @else 📦
                                @endif
                            </span>
                        </div>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ $resource->title }}</p>
                    <p class="text-sm text-gray-500 truncate">{{ $resource->description ?? 'Pas de description' }}</p>
                    <p class="text-xs text-gray-400">Par {{ $resource->user->name ?? 'Utilisateur inconnu' }} • {{ $resource->created_at->diffForHumans() }}</p>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                        @if($resource->category === 'image') bg-blue-100 text-blue-800
                        @elseif($resource->category === 'video') bg-red-100 text-red-800
                        @elseif($resource->category === 'document') bg-yellow-100 text-yellow-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($resource->category) }}
                    </span>
                    <a href="{{ route('admin.resources.show', $resource) }}"
                       class="text-green-600 hover:text-green-700 text-sm font-medium">
                        Voir
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Quick Stats -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions rapides</h3>
            <div class="space-y-3">
                <a href="{{ route('admin.registrations.create') }}"
                   class="flex items-center space-x-3 p-3 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span class="text-sm font-medium text-orange-800">Ajouter une inscription</span>
                </a>
               
                <a href="{{ route('admin.resources.create') }}"
                   class="flex items-center space-x-3 p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span class="text-sm font-medium text-green-800">Ajouter une ressource</span>
                </a>
                @if($pendingEvents->isNotEmpty())
                <a href="{{ route('admin.events.index') }}?status=pending"
                   class="flex items-center space-x-3 p-3 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-medium text-yellow-800">Modérer les événements ({{ $stats['pending_events'] }})</span>
                </a>
                @endif
            </div>
        </div>

        <!-- System Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations système</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Version Laravel</span>
                    <span class="text-sm font-medium text-gray-900">{{ app()->version() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">PHP Version</span>
                    <span class="text-sm font-medium text-gray-900">{{ PHP_VERSION }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Base de données</span>
                    <span class="text-sm font-medium text-gray-900">{{ config('database.default') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Dernière activité</span>
                    <span class="text-sm font-medium text-gray-900">{{ now()->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script pour le formulaire de rejet (à ajouter) -->
<script>
function showRejectForm(eventId) {
    // Implémentez la logique pour afficher un formulaire de rejet
    const reason = prompt('Veuillez saisir la raison du rejet :');
    if (reason) {
        // Soumettre le formulaire de rejet
        fetch(`/admin/events/${eventId}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ reason: reason })
        }).then(response => {
            if (response.ok) {
                location.reload();
            }
        });
    }
}
</script>
@endsection