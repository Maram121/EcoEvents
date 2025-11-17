<x-events-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="glass-card rounded-3xl p-8 mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                            Mes Partenaires
                        </h1>
                        <p class="text-logo-forest/70 mt-2">Gérez tous vos partenaires écologiques</p>
                    </div>
                    <x-primary-button>
                        <a href="{{ route('partners.create') }}" class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Nouveau Partenaire
                        </a>
                    </x-primary-button>
                </div>
            </div>

            <!-- Messages de succès -->
            @if (session('success'))
                <div class="glass-effect rounded-xl p-4 mb-6 border border-logo-green/50">
                    <p class="text-logo-green font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Partners Grid -->
            @if($partners->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($partners as $partner)
                <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 hover:shadow-xl transition-all duration-300">
                    <div class="h-48 bg-gradient-to-br from-logo-green to-logo-lime flex items-center justify-center">
                        @if($partner->logo)
                            <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M12,6A6,6 0 0,0 6,12A6,6 0 0,0 12,18A6,6 0 0,0 18,12A6,6 0 0,0 12,6M12,8A4,4 0 0,1 16,12A4,4 0 0,1 12,16A4,4 0 0,1 8,12A4,4 0 0,1 12,8Z"/>
                            </svg>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-bold text-logo-forest">{{ $partner->name }}</h3>
                            <span class="px-3 py-1 text-xs rounded-full font-medium
                                @if($partner->status == 'active') bg-logo-green/20 text-logo-green
                                @elseif($partner->status == 'inactive') bg-gray-200 text-gray-600
                                @elseif($partner->status == 'in_progress') bg-blue-200 text-blue-600
                                @else bg-yellow-200 text-yellow-600 @endif">
                                {{ ucfirst(str_replace('_', ' ', $partner->status)) }}
                            </span>
                        </div>
                        <p class="text-logo-forest/70 mb-2 text-sm">{{ ucfirst($partner->type) }}</p>
                        <p class="text-logo-forest/70 mb-4 text-sm line-clamp-2">{{ $partner->description }}</p>

                        <div class="space-y-2 mb-4">
                            <div class="flex items-center text-sm text-logo-forest/70">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20,8L12,13L4,8V6L12,11L20,6M20,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V6C22,4.89 21.1,4 20,4Z"/>
                                </svg>
                                {{ $partner->email }}
                            </div>
                            @if($partner->phone)
                            <div class="flex items-center text-sm text-logo-forest/70">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M6.62,10.79c1.44,2.83 3.76,5.14 6.59,6.59l2.2-2.2c0.27-0.27 0.67-0.36 1.02-0.24 c1.12,0.37 2.33,0.57 3.57,0.57c0.55,0 1,0.45 1,1V20c0,0.55-0.45,1-1,1c-9.39,0-17-7.61-17-17c0-0.55 0.45-1 1-1h3.5 c0.55,0 1,0.45 1,1c0,1.25 0.2,2.45 0.57,3.57c0.11,0.35 0.03,0.74-0.25,1.02L6.62,10.79z"/>
                                </svg>
                                {{ $partner->phone }}
                            </div>
                            @endif
                            <div class="flex items-center text-sm text-logo-forest/70">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19,4H17V3a1,1 0 0,0-1-1H8A1,1 0 0,0 7,3V4H5A3,3 0 0,0 2,7V8H22V7A3,3 0 0,0 19,4M5,20A3,3 0 0,0 8,23H16A3,3 0 0,0 19,20V10H5V20Z"/>
                                </svg>
                                Depuis le {{ $partner->partnership_start_date->format('d M Y') }}
                            </div>
                        </div>

                        <div class="flex justify-between items-center">
                            <div class="flex space-x-2">
                                <x-secondary-button class="!px-3 !py-2">
                                    <a href="{{ route('partners.edit', $partner) }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                </x-secondary-button>
                                <form action="{{ route('partners.destroy', $partner) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <x-secondary-button type="submit" class="!px-3 !py-2 text-red-500 hover:bg-red-500/20" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce partenaire ?')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </x-secondary-button>
                                </form>
                            </div>
                            <x-primary-button class="!px-4 !py-2 text-sm">
                                <a href="{{ route('partners.show', $partner) }}">Voir détails</a>
                            </x-primary-button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <!-- Aucun partenaire -->
            <div class="glass-card rounded-2xl p-12 text-center">
                <svg class="w-16 h-16 text-logo-forest/40 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17,20H7A3,3 0 0,1 4,17V7A3,3 0 0,1 7,4H17A3,3 0 0,1 20,7V17A3,3 0 0,1 17,20Z"/>
                </svg>
                <h3 class="text-xl font-bold text-logo-forest mb-2">Aucun partenaire créé</h3>
                <p class="text-logo-forest/70 mb-6">Commencez par créer votre premier partenaire écologique</p>
                <x-primary-button>
                    <a href="{{ route('partners.create') }}">Créer mon premier partenaire</a>
                </x-primary-button>
            </div>
            @endif
        </div>
    </div>
</x-events-layout>
