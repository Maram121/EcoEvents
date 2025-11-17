<x-events-layout>
    <div class="min-h-screen py-12 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute w-80 h-80 bg-gradient-to-br from-logo-green/15 to-logo-teal/15 rounded-full blur-3xl animate-float-slow" style="top: 15%; left: -5%;"></div>
            <div class="absolute w-60 h-60 bg-gradient-to-br from-logo-teal/10 to-logo-forest/10 rounded-full blur-2xl animate-float-reverse" style="top: 65%; right: -3%;"></div>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Header -->
            <div class="text-center mb-12">
                <div class="flex items-center justify-center gap-3 mb-6">
                    <a href="{{ route('resources.index') }}" class="flex items-center justify-center w-10 h-10 rounded-xl glass-card hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-logo-green/10">
                        <div class="w-2 h-2 rounded-full bg-logo-green"></div>
                        <span class="text-logo-forest/70 text-sm font-medium">Détail de la ressource</span>
                    </div>
                </div>
                
                <h1 class="text-4xl font-bold mb-4">
                    <span class="bg-gradient-to-r from-logo-green via-logo-teal to-logo-forest bg-clip-text text-transparent">
                        {{ $resource->title }}
                    </span>
                </h1>
                <p class="text-logo-forest/60 text-lg max-w-xl mx-auto">
                    Découvrez cette ressource écologique partagée par notre communauté
                </p>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                <!-- Resource Preview -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300">
                    <div class="mb-6">
                        @if($resource->category === 'image' && $resource->file_path)
                            <div class="rounded-xl overflow-hidden border border-logo-forest/20">
                                <img src="{{ asset('storage/' . $resource->file_path) }}"
                                     alt="{{ $resource->title }}"
                                     class="w-full h-64 object-cover hover:scale-105 transition-transform duration-500">
                            </div>

                        @elseif($resource->category === 'video' && $resource->file_path)
                            <div class="rounded-xl overflow-hidden border border-logo-forest/20">
                                <video controls class="w-full h-64 object-cover" preload="metadata">
                                    <source src="{{ asset('storage/' . $resource->file_path) }}" type="{{ $resource->file_type }}">
                                    Votre navigateur ne supporte pas la lecture de vidéos.
                                </video>
                            </div>

                        @elseif($resource->category === 'document')
                            <div class="h-64 flex flex-col items-center justify-center bg-gradient-to-br from-logo-green/10 to-logo-teal/10 rounded-xl border border-logo-forest/20">
                                @if(strtolower($resource->file_type) === 'application/pdf')
                                    <div class="text-6xl mb-4">📄</div>
                                    <p class="text-lg font-semibold text-logo-forest mb-2">Document PDF</p>
                                    <div class="px-3 py-1 bg-red-500 text-white rounded-full text-sm font-semibold">PDF</div>
                                @elseif(strtolower($resource->file_type) === 'text/plain')
                                    <div class="text-6xl mb-4">📝</div>
                                    <p class="text-lg font-semibold text-logo-forest mb-2">Fichier texte</p>
                                    <div class="px-3 py-1 bg-blue-500 text-white rounded-full text-sm font-semibold">TXT</div>
                                @else
                                    <div class="text-6xl mb-4">📄</div>
                                    <p class="text-lg font-semibold text-logo-forest mb-2">Document</p>
                                    <div class="px-3 py-1 bg-gray-500 text-white rounded-full text-sm font-semibold">
                                        {{ strtoupper(pathinfo($resource->file_path, PATHINFO_EXTENSION)) }}
                                    </div>
                                @endif
                            </div>

                        @else
                            <div class="h-64 flex flex-col items-center justify-center bg-gradient-to-br from-logo-forest/10 to-logo-green/10 rounded-xl border border-logo-forest/20">
                                <svg class="w-16 h-16 text-logo-forest mb-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                                </svg>
                                <p class="text-lg font-semibold text-logo-forest">Fichier {{ ucfirst($resource->category) }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Download Button -->
                    <div class="text-center">
                        <a href="{{ asset('storage/' . $resource->file_path) }}"
                           download
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold hover:shadow-lg hover:shadow-logo-green/20 transition-all duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M5,20H19V18H5M19,9H15V3H9V9H5L12,16L19,9Z"/>
                            </svg>
                            Télécharger
                        </a>
                    </div>
                </div>

                <!-- Resource Details -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-logo-forest">Détails de la ressource</h2>
                    </div>

                    <div class="space-y-6">
                        <!-- Description -->
                        <div>
                            <h3 class="text-sm font-semibold text-logo-forest mb-2">Description</h3>
                            <div class="bg-white/50 rounded-xl p-4 border border-logo-forest/10">
                                <p class="text-logo-forest/70 leading-relaxed">
                                    {{ $resource->description ?? 'Aucune description disponible pour cette ressource.' }}
                                </p>
                            </div>
                        </div>

                        <!-- Metadata Grid -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/50 rounded-xl p-4 border border-logo-forest/10">
                                <h4 class="text-xs font-semibold text-logo-forest/60 uppercase tracking-wide mb-1">Catégorie</h4>
                                <p class="text-logo-forest font-medium">{{ ucfirst($resource->category) }}</p>
                            </div>
                            <div class="bg-white/50 rounded-xl p-4 border border-logo-forest/10">
                                <h4 class="text-xs font-semibold text-logo-forest/60 uppercase tracking-wide mb-1">Type de fichier</h4>
                                <p class="text-logo-forest font-medium">{{ $resource->file_type ?? 'N/A' }}</p>
                            </div>
                            <div class="bg-white/50 rounded-xl p-4 border border-logo-forest/10">
                                <h4 class="text-xs font-semibold text-logo-forest/60 uppercase tracking-wide mb-1">Taille</h4>
                                <p class="text-logo-forest font-medium">
                                    @if($resource->file_size)
                                        {{ number_format($resource->file_size / 1024, 1) }} KB
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>
                            <div class="bg-white/50 rounded-xl p-4 border border-logo-forest/10">
                                <h4 class="text-xs font-semibold text-logo-forest/60 uppercase tracking-wide mb-1">Visibilité</h4>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $resource->is_public ? 'bg-logo-green/20 text-logo-green' : 'bg-logo-forest/20 text-logo-forest' }}">
                                    {{ $resource->is_public ? 'Public' : 'Privé' }}
                                </span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-between pt-6 border-t border-logo-forest/10">
                            <a href="{{ route('resources.edit', $resource->id) }}"
                               class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/50 border border-logo-forest/20 text-logo-forest hover:bg-logo-forest/5 transition-all duration-300 font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Modifier
                            </a>

                            <form action="{{ route('resources.destroy', $resource->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette ressource ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/50 border border-red-200 text-red-500 hover:bg-red-50 transition-all duration-300 font-medium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Back Button -->
            <div class="text-center">
                <a href="{{ route('resources.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl glass-card border border-logo-forest/20 text-logo-forest hover:bg-logo-forest/5 transition-all duration-300 font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Retour aux ressources
                </a>
            </div>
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
        
        .animate-float-slow {
            animation: float-slow 25s ease-in-out infinite;
        }
        
        .animate-float-reverse {
            animation: float-reverse 20s ease-in-out infinite;
        }
    </style>
</x-events-layout>