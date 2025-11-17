<x-events-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="glass-card rounded-3xl p-8 mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                            👥 Participants - {{ $event->title }}
                        </h1>
                        <p class="text-logo-forest/70 mt-2">
                            Gestion des participants pour cet événement
                        </p>
                    </div>
                    <div class="flex space-x-3">
                        <x-secondary-button>
                            <a href="{{ route('events.show', $event) }}" class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                Retour à l'événement
                            </a>
                        </x-secondary-button>
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="glass-card rounded-2xl p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="text-center p-3 rounded-lg bg-logo-green/10 border border-logo-green/20">
                        <div class="text-2xl font-bold text-logo-green">{{ $event->registrations->count() }}</div>
                        <div class="text-sm text-logo-forest/70">Total inscrits</div>
                    </div>
                    <div class="text-center p-3 rounded-lg bg-blue-500/10 border border-blue-500/20">
                        <div class="text-2xl font-bold text-blue-500">{{ $event->registrations()->where('status', 'confirmed')->count() }}</div>
                        <div class="text-sm text-logo-forest/70">Confirmés</div>
                    </div>
                    <div class="text-center p-3 rounded-lg bg-orange-500/10 border border-orange-500/20">
                        <div class="text-2xl font-bold text-orange-500">{{ $event->registrations()->where('payment_status', 'unpaid')->count() }}</div>
                        <div class="text-sm text-logo-forest/70">En attente paiement</div>
                    </div>
                    <div class="text-center p-3 rounded-lg bg-purple-500/10 border border-purple-500/20">
                        <div class="text-2xl font-bold text-purple-500">{{ $event->capacity - $event->registrations->count() }}</div>
                        <div class="text-sm text-logo-forest/70">Places restantes</div>
                    </div>
                </div>
            </div>

            <!-- Liste des participants -->
            @if($registrations->count() > 0)
            <div class="glass-card rounded-2xl p-6">
                <h3 class="text-xl font-bold text-logo-forest mb-4">Liste des participants</h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-logo-forest/20">
                                <th class="text-left py-3 px-4 text-logo-forest font-medium">Participant</th>
                                <th class="text-left py-3 px-4 text-logo-forest font-medium">Date d'inscription</th>
                                <th class="text-left py-3 px-4 text-logo-forest font-medium">Statut</th>
                                <th class="text-left py-3 px-4 text-logo-forest font-medium">Paiement</th>
                                <th class="text-left py-3 px-4 text-logo-forest font-medium">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($registrations as $registration)
                            <tr class="border-b border-logo-forest/10 hover:bg-logo-green/5">
                                <td class="py-3 px-4">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-logo-green/20 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-logo-green font-bold text-sm">
                                                {{ substr($registration->user->name, 0, 1) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="font-medium text-logo-forest">{{ $registration->user->name }}</div>
                                            <div class="text-sm text-logo-forest/70">{{ $registration->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-logo-forest/70">
                                    {{ \Carbon\Carbon::parse($registration->registration_date)->format('d/m/Y H:i') }}
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        @if($registration->status === 'confirmed') bg-green-500/20 text-green-500
                                        @elseif($registration->status === 'cancelled') bg-red-500/20 text-red-500
                                        @else bg-gray-500/20 text-gray-500 @endif">
                                        {{ ucfirst($registration->status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        @if($registration->payment_status === 'paid') bg-green-500/20 text-green-500
                                        @elseif($registration->payment_status === 'unpaid') bg-orange-500/20 text-orange-500
                                        @elseif($registration->payment_status === 'refunded') bg-purple-500/20 text-purple-500
                                        @else bg-gray-500/20 text-gray-500 @endif">
                                        {{ ucfirst($registration->payment_status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    @if($registration->status === 'confirmed')
                                    <form action="{{ route('registrations.destroy', $registration->event_id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="user_id" value="{{ $registration->user_id }}">
                                        <button type="submit" 
                                            class="text-red-500 hover:text-red-700 text-sm font-medium"
                                            onclick="return confirm('Annuler l\\'inscription de {{ $registration->user->name }} ?')">
                                            Annuler
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $registrations->links() }}
                </div>
            </div>
            @else
            <div class="glass-card rounded-2xl p-12 text-center">
                <svg class="w-16 h-16 text-logo-forest/40 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <h3 class="text-xl font-bold text-logo-forest mb-2">
                    Aucun participant
                </h3>
                <p class="text-logo-forest/70">
                    Aucun participant ne s'est encore inscrit à cet événement.
                </p>
            </div>
            @endif
        </div>
    </div>
</x-events-layout>