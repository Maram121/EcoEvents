<x-events-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="glass-card rounded-3xl p-8 mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('partners.index') }}" class="text-logo-teal hover:text-logo-dark-teal transition-colors duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-3xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                                Détails du Partenaire
                            </h1>
                            <p class="text-logo-forest/70 mt-2">Informations complètes sur votre partenaire</p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <x-secondary-button>
                            <a href="{{ route('partners.edit', $partner) }}" class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Modifier
                            </a>
                        </x-secondary-button>
                    </div>
                </div>
            </div>

            <!-- Partner Details -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Logo/Image -->
                    <div class="glass-card rounded-2xl overflow-hidden">
                        <div class="h-64 bg-gradient-to-br from-logo-green to-logo-lime flex items-center justify-center">
                            @if($partner->logo)
                                <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M12,6A6,6 0 0,0 6,12A6,6 0 0,0 12,18A6,6 0 0,0 18,12A6,6 0 0,0 12,6M12,8A4,4 0 0,1 16,12A4,4 0 0,1 12,16A4,4 0 0,1 8,12A4,4 0 0,1 12,8Z"/>
                                </svg>
                            @endif
                        </div>
                    </div>

                    <!-- Description -->
                    @if($partner->description)
                    <div class="glass-card rounded-2xl p-6">
                        <h2 class="text-xl font-bold text-logo-forest mb-4">Description</h2>
                        <p class="text-logo-forest/70 leading-relaxed whitespace-pre-line">{{ $partner->description }}</p>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Partner Info Card -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-4">Informations générales</h3>
                        <div class="space-y-4">
                            <div class="flex items-center text-logo-forest/70">
                                <svg class="w-5 h-5 mr-3 text-logo-green" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M12,6A6,6 0 0,0 6,12A6,6 0 0,0 12,18A6,6 0 0,0 18,12A6,6 0 0,0 12,6M12,8A4,4 0 0,1 16,12A4,4 0 0,1 12,16A4,4 0 0,1 8,12A4,4 0 0,1 12,8Z"/>
                                </svg>
                                <div>
                                    <p class="font-medium">{{ ucfirst($partner->type) }}</p>
                                </div>
                            </div>
                            <div class="flex items-center text-logo-forest/70">
                                <svg class="w-5 h-5 mr-3 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20,8L12,13L4,8V6L12,11L20,6M20,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V6C22,4.89 21.1,4 20,4Z"/>
                                </svg>
                                <div>
                                    <p class="font-medium">{{ $partner->email }}</p>
                                </div>
                            </div>
                            @if($partner->phone)
                            <div class="flex items-center text-logo-forest/70">
                                <svg class="w-5 h-5 mr-3 text-logo-lime" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M6.62,10.79c1.44,2.83 3.76,5.14 6.59,6.59l2.2-2.2c0.27-0.27 0.67-0.36 1.02-0.24 c1.12,0.37 2.33,0.57 3.57,0.57c0.55,0 1,0.45 1,1V20c0,0.55-0.45,1-1,1c-9.39,0-17-7.61-17-17c0-0.55 0.45-1 1-1h3.5 c0.55,0 1,0.45 1,1c0,1.25 0.2,2.45 0.57,3.57c0.11,0.35 0.03,0.74-0.25,1.02L6.62,10.79z"/>
                                </svg>
                                <div>
                                    <p class="font-medium">{{ $partner->phone }}</p>
                                </div>
                            </div>
                            @endif
                            @if($partner->website)
                            <div class="flex items-center text-logo-forest/70">
                                <svg class="w-5 h-5 mr-3 text-logo-forest" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16.36,14C16.44,13.34 16.5,12.68 16.5,12C16.5,11.32 16.44,10.66 16.36,10H19.74C19.9,10.64 20,11.31 20,12C20,12.69 19.9,13.36 19.74,14M14.59,19.56C15.19,18.45 15.65,17.25 15.97,16H18.92C17.96,17.65 16.43,18.93 14.59,19.56M14.34,14H9.66C9.56,13.34 9.5,12.68 9.5,12C9.5,11.32 9.56,10.65 9.66,10H14.34C14.43,10.65 14.5,11.32 14.5,12C14.5,12.68 14.43,13.34 14.34,14M12,19.96C11.17,18.76 10.5,17.43 10.09,16H13.91C13.5,17.43 12.83,18.76 12,19.96M8,8H5.08C6.03,6.34 7.57,5.06 9.4,4.44C8.81,5.55 8.35,6.75 8,8M5.08,16H8C8.35,17.25 8.81,18.45 9.4,19.56C7.57,18.93 6.03,17.65 5.08,16M4.26,14C4.1,13.36 4,12.69 4,12C4,11.31 4.1,10.64 4.26,10H7.64C7.56,10.66 7.5,11.32 7.5,12C7.5,12.68 7.56,13.34 7.64,14M12,4.03C12.83,5.23 13.5,6.57 13.91,8H10.09C10.5,6.57 11.17,5.23 12,4.03M18.92,8H15.97C15.65,6.75 15.19,5.55 14.59,4.44C16.43,5.07 17.96,6.34 18.92,8M12,2C6.48,2 2,6.48 2,12C2,17.52 6.48,22 12,22C17.52,22 22,17.52 22,12C22,6.48 17.52,2 12,2Z"/>
                                </svg>
                                <div>
                                    <a href="{{ $partner->website }}" target="_blank" class="font-medium text-logo-teal hover:underline">{{ $partner->website }}</a>
                                </div>
                            </div>
                            @endif
                            @if($partner->address)
                            <div class="flex items-center text-logo-forest/70">
                                <svg class="w-5 h-5 mr-3 text-logo-dark-teal" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12,11.5A2.5,2.5 0 0,1 9.5,9A2.5,2.5 0 0,1 12,6.5A2.5,2.5 0 0,1 14.5,9A2.5,2.5 0 0,1 12,11.5M12,2A7,7 0 0,0 5,9C5,14.25 12,22 12,22C12,22 19,14.25 19,9A7,7 0 0,0 12,2Z"/>
                                </svg>
                                <div>
                                    <p class="font-medium">{{ $partner->address }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Partnership Info Card -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-4">Partenariat</h3>
                        <div class="space-y-4">
                            <div class="flex items-center text-logo-forest/70">
                                <svg class="w-5 h-5 mr-3 text-logo-green" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19,4H17V3a1,1 0 0,0-1-1H8A1,1 0 0,0 7,3V4H5A3,3 0 0,0 2,7V8H22V7A3,3 0 0,0 19,4M5,20A3,3 0 0,0 8,23H16A3,3 0 0,0 19,20V10H5V20Z"/>
                                </svg>
                                <div>
                                    <p class="font-medium">Début: {{ $partner->partnership_start_date->format('d M Y') }}</p>
                                    @if($partner->partnership_end_date)
                                        <p class="text-sm">Fin: {{ $partner->partnership_end_date->format('d M Y') }}</p>
                                    @else
                                        <p class="text-sm">Partenariat permanent</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Card -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-4">Statut</h3>
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full mr-3
                                @if($partner->status == 'active') bg-logo-green
                                @elseif($partner->status == 'inactive') bg-gray-400
                                @elseif($partner->status == 'in_progress') bg-blue-500
                                @else bg-teal-500 @endif">
                            </div>
                            <span class="font-medium
                                @if($partner->status == 'active') text-logo-green
                                @elseif($partner->status == 'inactive') text-gray-600
                                @elseif($partner->status == 'in_progress') text-blue-600
                                @else text-teal-600 @endif">
                                {{ ucfirst(str_replace('_', ' ', $partner->status)) }}
                            </span>
                        </div>
                        <p class="text-sm text-logo-forest/70 mt-2">
                            @if($partner->status == 'active')
                                Le partenariat est actif
                            @elseif($partner->status == 'inactive')
                                Le partenariat est inactif
                            @elseif($partner->status == 'in_progress')
                                Le partenariat est en cours de négociation
                            @else
                                Le partenariat est terminé
                            @endif
                        </p>
                    </div>

                    <!-- Actions Card -->
                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-logo-forest mb-4">Actions</h3>
                        <div class="space-y-3">
                            <x-primary-button class="w-full justify-center">
                                Contacter le partenaire
                            </x-primary-button>
                            <div class="flex space-x-2">
                                <x-secondary-button class="flex-1 justify-center">
                                    <a href="{{ route('partners.edit', $partner) }}">Modifier</a>
                                </x-secondary-button>
                                <form action="{{ route('partners.destroy', $partner) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <x-secondary-button type="submit" class="w-full justify-center text-red-500 hover:bg-red-500/20" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce partenaire ?')">
                                        Supprimer
                                    </x-secondary-button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-events-layout>
