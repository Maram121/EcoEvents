@extends('admin.layouts.app')

@section('title', 'Gestion des Inscriptions')
@section('page-title', 'Inscriptions')
@section('page-description', 'Gérez toutes les inscriptions aux événements')

@section('content')
<div class="space-y-6">
    <!-- Header Actions with Filters -->
    <div class="glass-effect rounded-xl p-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Filtres de recherche</h2>
                <p class="text-gray-600 text-sm">Filtrez les inscriptions selon vos critères</p>
            </div>
            
            <div class="flex items-center space-x-3">
                <!-- View Toggle -->
                <div class="flex bg-gray-100 rounded-lg p-1">
                    <button id="gridViewBtn" class="flex items-center space-x-2 px-3 py-2 rounded-md bg-white shadow-sm transition-all duration-200 view-toggle active">
                        <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        <span class="text-sm font-medium">Grille</span>
                    </button>
                    <button id="tableViewBtn" class="flex items-center space-x-2 px-3 py-2 rounded-md text-gray-600 hover:text-gray-700 transition-all duration-200 view-toggle">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-sm font-medium">Tableau</span>
                    </button>
                </div>
                
                <a href="{{ route('admin.registrations.create') }}" class="flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:shadow-lg transition transform hover:scale-105">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="font-semibold">Nouvelle Inscription</span>
                </a>
            </div>
        </div>

        <!-- Filters Form -->
        <form method="GET" action="{{ route('admin.registrations.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Nom, email, événement..."
                           class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent w-full">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="">Tous les statuts</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                    <option value="waitlist" {{ request('status') == 'waitlist' ? 'selected' : '' }}>File d'attente</option>
                </select>
            </div>

            <!-- Payment Status Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Paiement</label>
                <select name="payment_status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="">Tous les statuts</option>
                    <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Non payé</option>
                    <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Payé</option>
                    <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>Remboursé</option>
                </select>
            </div>

            <!-- Date Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date d'inscription</label>
                <input type="date" name="registration_date" value="{{ request('registration_date') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
            </div>

            <!-- Action Buttons -->
            <div class="md:col-span-2 lg:col-span-4 flex gap-3 items-end">
                <button type="submit" class="flex-1 bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition font-medium">
                    Appliquer les filtres
                </button>
                <a href="{{ route('admin.registrations.index') }}" class="flex-1 bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition text-center font-medium">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Grid View -->
    <div id="gridView" class="view-content">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($registrations as $registration)
            <div class="glass-effect rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-4 relative">
                    <div class="flex items-center justify-between text-white">
                        <span class="text-sm font-semibold">ID: #{{ $registration->id }}</span>
                        <span class="px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-xs font-semibold">
                            {{ $registration->status }}
                        </span>
                    </div>
                </div>
                
                <div class="p-6 space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Participant</p>
                            <p class="font-semibold text-gray-800">{{ $registration->user->name ?? 'Utilisateur #' . $registration->user_id }}</p>
                            <p class="text-xs text-gray-500">{{ $registration->user->email ?? '' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Événement</p>
                            <p class="font-semibold text-gray-800">{{ $registration->event->title ?? 'Événement #' . $registration->event_id }}</p>
                            <p class="text-xs text-gray-500">{{ $registration->event->date->format('d/m/Y') ?? '' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <span class="px-3 py-1 {{ $registration->payment_status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }} text-xs font-semibold rounded-full">
                            {{ $registration->payment_status === 'paid' ? 'Payé' : 'Non payé' }}
                        </span>
                        <!-- Attendance Link -->
                        @if($registration->attendance)
                        <a href="{{ route('admin.attendances.index') }}#attendance-{{ $registration->id }}" 
                           class="text-xs text-blue-600 hover:text-blue-800 flex items-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <span>Voir présence</span>
                        </a>
                        @endif
                    </div>

                    <div class="flex items-center space-x-2 pt-4 border-t">
                        <a href="{{ route('admin.registrations.show', $registration) }}" class="flex-1 px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition text-center text-sm font-medium">
                            Voir
                        </a>
                        <a href="{{ route('admin.registrations.edit', $registration) }}" class="flex-1 px-4 py-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition text-center text-sm font-medium">
                            Modifier
                        </a>
                        <button onclick="confirmDelete({{ $registration->id }}, {{ $registration->attendance ? 'true' : 'false' }})" class="px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full glass-effect rounded-xl p-12 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Aucune inscription</h3>
                <p class="text-gray-600 mb-4">Commencez par créer votre première inscription</p>
                <a href="{{ route('admin.registrations.create') }}" class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:shadow-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="font-semibold">Créer une inscription</span>
                </a>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Table View -->
    <div id="tableView" class="view-content hidden">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Participant</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Événement</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Inscription</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paiement</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Présence</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($registrations as $registration)
                        <tr class="hover:bg-gray-50 transition-colors" id="registration-{{ $registration->id }}">
                            <td class="px-4 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full flex items-center justify-center text-white text-sm font-semibold">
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
                            <td class="px-4 py-4 text-sm text-gray-900">
                                {{ $registration->registration_date?->format('d/m/Y H:i') ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-4">
                                <div class="relative group">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold cursor-pointer transition-colors
                                        @if($registration->status === 'confirmed') bg-green-100 text-green-800 hover:bg-green-200
                                        @elseif($registration->status === 'pending') bg-yellow-100 text-yellow-800 hover:bg-yellow-200
                                        @elseif($registration->status === 'checked_in') bg-blue-100 text-blue-800 hover:bg-blue-200
                                        @elseif($registration->status === 'cancelled') bg-red-100 text-red-800 hover:bg-red-200
                                        @elseif($registration->status === 'waitlist') bg-purple-100 text-purple-800 hover:bg-purple-200
                                        @else bg-gray-100 text-gray-800 hover:bg-gray-200
                                        @endif"
                                        onclick="toggleStatusDropdown({{ $registration->id }})">
                                        {{ ucfirst($registration->status) }}
                                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </span>
                                    
                                    <!-- Status Dropdown -->
                                    <div id="status-dropdown-{{ $registration->id }}" class="hidden absolute left-0 mt-1 w-32 bg-white border border-gray-200 rounded-lg shadow-lg z-10">
                                        <form class="p-2 space-y-1">
                                            <button type="button" onclick="updateStatus({{ $registration->id }}, 'pending')" 
                                                    class="w-full text-left px-2 py-1 text-xs text-yellow-600 hover:bg-yellow-50 rounded">En attente</button>
                                            <button type="button" onclick="updateStatus({{ $registration->id }}, 'confirmed')" 
                                                    class="w-full text-left px-2 py-1 text-xs text-green-600 hover:bg-green-50 rounded">Confirmé</button>
                                           
                                            <button type="button" onclick="updateStatus({{ $registration->id }}, 'cancelled')" 
                                                    class="w-full text-left px-2 py-1 text-xs text-red-600 hover:bg-red-50 rounded">Annulé</button>
                                            <button type="button" onclick="updateStatus({{ $registration->id }}, 'waitlist')" 
                                                    class="w-full text-left px-2 py-1 text-xs text-purple-600 hover:bg-purple-50 rounded">File d'attente</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="relative group">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold cursor-pointer transition-colors
                                        @if($registration->payment_status === 'paid') bg-green-100 text-green-800 hover:bg-green-200
                                        @elseif($registration->payment_status === 'unpaid') bg-red-100 text-red-800 hover:bg-red-200
                                        @elseif($registration->payment_status === 'refunded') bg-yellow-100 text-yellow-800 hover:bg-yellow-200
                                        @else bg-gray-100 text-gray-800 hover:bg-gray-200
                                        @endif"
                                        onclick="togglePaymentDropdown({{ $registration->id }})">
                                        {{ $registration->payment_status === 'paid' ? 'Payé' : ($registration->payment_status === 'refunded' ? 'Remboursé' : 'Non payé') }}
                                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </span>
                                    
                                    <!-- Payment Dropdown -->
                                    <div id="payment-dropdown-{{ $registration->id }}" class="hidden absolute left-0 mt-1 w-28 bg-white border border-gray-200 rounded-lg shadow-lg z-10">
                                        <form class="p-2 space-y-1">
                                            <button type="button" onclick="updatePaymentStatus({{ $registration->id }}, 'unpaid')" 
                                                    class="w-full text-left px-2 py-1 text-xs text-red-600 hover:bg-red-50 rounded">Non payé</button>
                                            <button type="button" onclick="updatePaymentStatus({{ $registration->id }}, 'paid')" 
                                                    class="w-full text-left px-2 py-1 text-xs text-green-600 hover:bg-green-50 rounded">Payé</button>
                                            <button type="button" onclick="updatePaymentStatus({{ $registration->id }}, 'refunded')" 
                                                    class="w-full text-left px-2 py-1 text-xs text-yellow-600 hover:bg-yellow-50 rounded">Remboursé</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                @if($registration->attendance)
                                <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Présent
                                </span>
                                @else
                                <span class="inline-flex items-center px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-semibold">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Absent
                                </span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('admin.registrations.show', $registration) }}" 
                                       class="px-3 py-1 bg-blue-600 text-white rounded text-sm hover:bg-blue-700 transition flex items-center space-x-1"
                                       title="Voir les détails">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <span>Détails</span>
                                    </a>
                                    <button onclick="confirmDelete({{ $registration->id }}, {{ $registration->attendance ? 'true' : 'false' }})" 
                                            class="px-3 py-1 bg-red-600 text-white rounded text-sm hover:bg-red-700 transition flex items-center space-x-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        <span>Supprimer</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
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
        </div>
    </div>

    <!-- Pagination -->
    @if($registrations->hasPages())
    <div class="flex justify-center">
        {{ $registrations->links() }}
    </div>
    @endif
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
let hasAttendance = false;

// View Toggle Functionality
document.addEventListener('DOMContentLoaded', function() {
    const gridViewBtn = document.getElementById('gridViewBtn');
    const tableViewBtn = document.getElementById('tableViewBtn');
    const gridView = document.getElementById('gridView');
    const tableView = document.getElementById('tableView');

    gridViewBtn.addEventListener('click', function() {
        gridViewBtn.classList.add('active', 'bg-white', 'shadow-sm');
        gridViewBtn.classList.remove('text-gray-600');
        tableViewBtn.classList.remove('active', 'bg-white', 'shadow-sm');
        tableViewBtn.classList.add('text-gray-600');
        gridView.classList.remove('hidden');
        tableView.classList.add('hidden');
    });

    tableViewBtn.addEventListener('click', function() {
        tableViewBtn.classList.add('active', 'bg-white', 'shadow-sm');
        tableViewBtn.classList.remove('text-gray-600');
        gridViewBtn.classList.remove('active', 'bg-white', 'shadow-sm');
        gridViewBtn.classList.add('text-gray-600');
        tableView.classList.remove('hidden');
        gridView.classList.add('hidden');
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.relative.group')) {
            document.querySelectorAll('[id^="status-dropdown-"], [id^="payment-dropdown-"]').forEach(dropdown => {
                dropdown.classList.add('hidden');
            });
        }
    });
});

// Status and Payment Dropdown Functions
function toggleStatusDropdown(registrationId) {
    const dropdown = document.getElementById('status-dropdown-' + registrationId);
    const allDropdowns = document.querySelectorAll('[id^="status-dropdown-"], [id^="payment-dropdown-"]');
    
    allDropdowns.forEach(d => {
        if (d !== dropdown) d.classList.add('hidden');
    });
    
    dropdown.classList.toggle('hidden');
}

function togglePaymentDropdown(registrationId) {
    const dropdown = document.getElementById('payment-dropdown-' + registrationId);
    const allDropdowns = document.querySelectorAll('[id^="status-dropdown-"], [id^="payment-dropdown-"]');
    
    allDropdowns.forEach(d => {
        if (d !== dropdown) d.classList.add('hidden');
    });
    
    dropdown.classList.toggle('hidden');
}

// Update Status Function
function updateStatus(registrationId, newStatus) {
    fetch(`/admin/registrations/${registrationId}/status`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: newStatus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the status badge
            const statusBadge = document.querySelector(`#registration-${registrationId} [onclick="toggleStatusDropdown(${registrationId})"]`);
            statusBadge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
            
            // Update classes based on new status
            statusBadge.className = 'inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold cursor-pointer transition-colors ' +
                getStatusClasses(newStatus);
            
            // Close dropdown
            document.getElementById('status-dropdown-' + registrationId).classList.add('hidden');
            
            // Show success message
            showToast('Statut mis à jour avec succès', 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Erreur lors de la mise à jour', 'error');
    });
}

// Update Payment Status Function
function updatePaymentStatus(registrationId, newPaymentStatus) {
    fetch(`/admin/registrations/${registrationId}/payment-status`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ payment_status: newPaymentStatus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the payment status badge
            const paymentBadge = document.querySelector(`#registration-${registrationId} [onclick="togglePaymentDropdown(${registrationId})"]`);
            const displayText = newPaymentStatus === 'paid' ? 'Payé' : (newPaymentStatus === 'refunded' ? 'Remboursé' : 'Non payé');
            paymentBadge.textContent = displayText;
            
            // Update classes based on new payment status
            paymentBadge.className = 'inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold cursor-pointer transition-colors ' +
                getPaymentStatusClasses(newPaymentStatus);
            
            // Close dropdown
            document.getElementById('payment-dropdown-' + registrationId).classList.add('hidden');
            
            // Show success message
            showToast('Statut de paiement mis à jour avec succès', 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Erreur lors de la mise à jour', 'error');
    });
}

// Helper functions for status classes
function getStatusClasses(status) {
    const classes = {
        'confirmed': 'bg-green-100 text-green-800 hover:bg-green-200',
        'pending': 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200',
        'checked_in': 'bg-blue-100 text-blue-800 hover:bg-blue-200',
        'cancelled': 'bg-red-100 text-red-800 hover:bg-red-200',
        'waitlist': 'bg-purple-100 text-purple-800 hover:bg-purple-200'
    };
    return classes[status] || 'bg-gray-100 text-gray-800 hover:bg-gray-200';
}

function getPaymentStatusClasses(paymentStatus) {
    const classes = {
        'paid': 'bg-green-100 text-green-800 hover:bg-green-200',
        'unpaid': 'bg-red-100 text-red-800 hover:bg-red-200',
        'refunded': 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200'
    };
    return classes[paymentStatus] || 'bg-gray-100 text-gray-800 hover:bg-gray-200';
}

// Toast notification function
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white font-medium z-50 transform transition-transform duration-300 ${
        type === 'success' ? 'bg-green-500' : 
        type === 'error' ? 'bg-red-500' : 
        'bg-blue-500'
    }`;
    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 3000);
}

// Delete functions (existing)
function confirmDelete(id, hasAttendances) {
    deleteId = id;
    hasAttendance = hasAttendances;
    
    const modal = document.getElementById('deleteModal');
    const title = document.getElementById('deleteModalTitle');
    const message = document.getElementById('deleteModalMessage');
    const warning = document.getElementById('cascadeWarning');
    
    title.textContent = 'Supprimer l\'inscription';
    
    if (hasAttendance) {
        message.textContent = 'Êtes-vous sûr de vouloir supprimer cette inscription ?';
        warning.classList.remove('hidden');
    } else {
        message.textContent = 'Êtes-vous sûr de vouloir supprimer cette inscription ? Cette action est irréversible.';
        warning.classList.add('hidden');
    }
    
    modal.classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    deleteId = null;
    hasAttendance = false;
}

function submitDelete() {
    if (deleteId) {
        const form = document.getElementById('deleteForm');
        form.action = `/admin/registrations/${deleteId}`;
        form.submit();
    }
}

// Smooth scroll to specific attendance when coming from registration
if (window.location.hash) {
    const targetElement = document.querySelector(window.location.hash);
    if (targetElement) {
        setTimeout(() => {
            targetElement.scrollIntoView({ 
                behavior: 'smooth',
                block: 'center'
            });
            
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
</script>

<style>
.glass-effect {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.view-toggle.active {
    background: white;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.view-content {
    transition: all 0.3s ease;
}
</style>
@endsection