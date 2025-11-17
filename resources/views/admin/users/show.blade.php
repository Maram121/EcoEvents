@extends('admin.layouts.app')

@section('title', 'Profil de ' . $user->name)
@section('page-title', 'Profil Utilisateur')
@section('page-description', 'Détails et activités de ' . $user->name)

@section('content')
<div class="space-y-6">
    <!-- En-tête du profil -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex flex-col md:flex-row md:items-start md:space-x-6">
            <!-- Avatar et info de base -->
            <div class="flex items-center space-x-4 mb-6 md:mb-0">
                <div class="w-20 h-20 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold text-2xl">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                    <p class="text-gray-600">{{ $user->email }}</p>
                    <p class="text-sm text-gray-500">Inscrit le {{ $user->created_at->format('d/m/Y') }}</p>
                </div>
            </div>

            <!-- Badge de rôle -->
            <div class="flex-1">
                <div class="flex flex-wrap gap-4">
                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                        @if($user->isAdmin()) bg-purple-100 text-purple-800
                        @elseif($user->isOrganizer()) bg-blue-100 text-blue-800
                        @else bg-green-100 text-green-800
                        @endif">
                        @if($user->isAdmin()) Administrateur
                        @elseif($user->isOrganizer()) Organisateur
                        @else Participant
                        @endif
                    </span>
                    
                    <!-- Actions -->
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.users.edit', $user) }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition-colors">
                            Modifier
                        </a>
                        @if(!$user->isAdmin() || $user->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700 transition-colors"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                Supprimer
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
            <div class="text-2xl font-bold text-blue-600">{{ $user->events_count }}</div>
            <div class="text-gray-600">Événements créés</div>
        </div>
        <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
            <div class="text-2xl font-bold text-green-600">{{ $user->registrations_count }}</div>
            <div class="text-gray-600">Participations</div>
        </div>
        <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
            <div class="text-2xl font-bold text-purple-600">{{ $user->articles_count }}</div>
            <div class="text-gray-600">Articles</div>
        </div>
        <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center">
            <div class="text-2xl font-bold text-orange-600">{{ $user->resources_count }}</div>
            <div class="text-gray-600">Ressources</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Événements créés -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Événements créés</h3>
                <a href="{{ route('admin.users.events', $user) }}" class="text-blue-600 hover:text-blue-700 text-sm">
                    Voir tout
                </a>
            </div>
            
            @if($events->isEmpty())
            <div class="text-center py-4 text-gray-500">
                Aucun événement créé
            </div>
            @else
            <div class="space-y-3">
                @foreach($events as $event)
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <div>
                        <p class="font-medium text-gray-900">{{ $event->title }}</p>
                        <p class="text-sm text-gray-500">{{ $event->date->format('d/m/Y') }} • {{ $event->location }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full
                        @if($event->status === 'published') bg-green-100 text-green-800
                        @elseif($event->status === 'pending') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ $event->status }}
                    </span>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Participations -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Participations</h3>
                <a href="{{ route('admin.users.registrations', $user) }}" class="text-blue-600 hover:text-blue-700 text-sm">
                    Voir tout
                </a>
            </div>
            
            @if($registrations->isEmpty())
            <div class="text-center py-4 text-gray-500">
                Aucune participation
            </div>
            @else
            <div class="space-y-3">
                @foreach($registrations as $registration)
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <div>
                        <p class="font-medium text-gray-900">{{ $registration->event->title }}</p>
                        <p class="text-sm text-gray-500">{{ $registration->event->date->format('d/m/Y') }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full
                        @if($registration->status === 'confirmed') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ $registration->status }}
                    </span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection