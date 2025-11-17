<x-events-layout>
    <div class="min-h-screen py-12 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute w-80 h-80 bg-gradient-to-br from-logo-green/15 to-logo-teal/15 rounded-full blur-3xl animate-float-slow" style="top: 15%; left: -5%;"></div>
            <div class="absolute w-60 h-60 bg-gradient-to-br from-logo-teal/10 to-logo-forest/10 rounded-full blur-2xl animate-float-reverse" style="top: 65%; right: -3%;"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Header Section -->
            <div class="text-center mb-16">
                <div class="flex items-center justify-center gap-3 mb-6">
                    <div class="flex items-center gap-2 px-4 py-2 rounded-full bg-logo-green/10">
                        <div class="w-2 h-2 rounded-full bg-logo-green"></div>
                        <span class="text-logo-forest/70 text-sm font-medium">Bibliothèque écologique</span>
                    </div>
                </div>
                
                <h1 class="text-4xl md:text-5xl font-bold mb-6">
                    <span class="bg-gradient-to-r from-logo-green via-logo-teal to-logo-forest bg-clip-text text-transparent">
                        📂 Nos Ressources
                    </span>
                </h1>
                <p class="text-xl text-logo-forest/60 mb-8 max-w-3xl mx-auto">
                    Découvrez et partagez des ressources écologiques pour sensibiliser et mobiliser autour de la protection de l'environnement
                </p>

                <!-- Actions Header -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="{{ route('resources.create') }}" class="flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold hover:shadow-lg hover:shadow-logo-green/20 transition-all duration-300">
                        <span>➕ Ajouter une ressource</span>
                    </a>
                    <button class="flex items-center gap-2 px-6 py-3 rounded-xl glass-card border border-logo-forest/20 text-logo-forest hover:bg-logo-forest/5 transition-all duration-300 font-medium">
                        <span>🔍 Explorer les ressources</span>
                    </button>
                </div>
            </div>

            <!-- Resources Grid Section -->
            <div class="mb-12">
                @if($resources->isEmpty())
                    <!-- Empty State -->
                    <div class="glass-card rounded-2xl p-12 text-center">
                        <div class="w-24 h-24 bg-gradient-to-r from-logo-green to-logo-teal rounded-full flex items-center justify-center mb-6 mx-auto">
                            <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-logo-forest mb-4">Aucune ressource disponible</h3>
                        <p class="text-logo-forest/60 mb-8 max-w-md mx-auto">
                            Soyez le premier à partager une ressource écologique pour enrichir notre bibliothèque collective !
                        </p>
                        <a href="{{ route('resources.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold hover:shadow-lg hover:shadow-logo-green/20 transition-all duration-300">
                            <span>➕ Ajouter la première ressource</span>
                        </a>
                    </div>
                @else
                    <!-- Resources Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($resources as $resource)
                            <div class="glass-card rounded-2xl overflow-hidden hover:scale-105 hover:shadow-xl transition-all duration-300 group">
                                <!-- Resource Preview -->
                                <div class="h-48 relative overflow-hidden bg-gradient-to-br from-logo-green/10 to-logo-teal/10">
                                    @if($resource->category === 'image' && $resource->file_path)
                                        <img src="{{ asset('storage/' . $resource->file_path) }}"
                                             alt="{{ $resource->title }}"
                                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    @elseif($resource->category === 'video' && $resource->file_path)
                                        <div class="w-full h-full flex items-center justify-center relative">
                                            <video class="w-full h-full object-cover" preload="metadata">
                                                <source src="{{ asset('storage/' . $resource->file_path) }}" type="{{ $resource->file_type }}">
                                            </video>
                                            <div class="absolute inset-0 bg-black/20 flex items-center justify-center">
                                                <div class="w-12 h-12 rounded-full bg-white/80 flex items-center justify-center">
                                                    <svg class="w-6 h-6 text-logo-teal" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M8 5v14l11-7z"/>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Document/Other Preview -->
                                        <div class="w-full h-full flex flex-col items-center justify-center text-logo-forest">
                                            @if($resource->category === 'document')
                                                @if(strtolower($resource->file_type) === 'application/pdf')
                                                    <div class="text-5xl mb-3">📄</div>
                                                    <div class="text-sm font-semibold bg-red-500 text-white px-3 py-1 rounded-full">PDF</div>
                                                @elseif(strtolower($resource->file_type) === 'text/plain')
                                                    <div class="text-5xl mb-3">📝</div>
                                                    <div class="text-sm font-semibold bg-blue-500 text-white px-3 py-1 rounded-full">TXT</div>
                                                @else
                                                    <div class="text-5xl mb-3">📄</div>
                                                    <div class="text-sm font-semibold bg-gray-500 text-white px-3 py-1 rounded-full">DOC</div>
                                                @endif
                                            @else
                                                <div class="text-5xl mb-3">📦</div>
                                                <div class="text-sm font-semibold bg-purple-500 text-white px-3 py-1 rounded-full">
                                                    {{ strtoupper($resource->category) }}
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                    
                                    <!-- Category Badge Overlay -->
                                    <div class="absolute top-4 left-4">
                                        <span class="text-xs bg-white/90 text-logo-forest px-3 py-1 rounded-full font-medium backdrop-blur-sm">
                                            {{ ucfirst($resource->category) }}
                                        </span>
                                    </div>
                                    
                                    @if($resource->is_public)
                                        <div class="absolute top-4 right-4">
                                            <span class="text-xs bg-logo-teal/90 text-white px-3 py-1 rounded-full font-medium backdrop-blur-sm">
                                                Public
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Resource Content -->
                                <div class="p-6">
                                    <h3 class="text-lg font-bold text-logo-forest mb-3 line-clamp-2">
                                        <a href="{{ route('resources.show', $resource->id) }}" 
                                           class="hover:text-logo-teal transition-colors duration-300">
                                            {{ $resource->title }}
                                        </a>
                                    </h3>
                                    
                                    <p class="text-logo-forest/60 text-sm mb-4 leading-relaxed line-clamp-3">
                                        {{ $resource->description ?: 'Aucune description disponible' }}
                                    </p>

                                    <!-- File Info -->
                                    @if($resource->category === 'document' && $resource->file_path)
                                        <div class="flex items-center gap-2 text-xs text-logo-forest/50 mb-4">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <span>{{ strtoupper(pathinfo($resource->file_path, PATHINFO_EXTENSION)) }}</span>
                                        </div>
                                    @endif

                                    <!-- Actions -->
                                    <div class="flex items-center justify-between pt-4 border-t border-logo-forest/10">
                                        <a href="{{ route('resources.edit', $resource->id) }}"
                                           class="flex items-center gap-2 text-sm text-logo-teal hover:text-logo-green transition-colors duration-300 font-medium">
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
                                            <button type="submit" class="flex items-center gap-2 text-sm text-red-400 hover:text-red-600 transition-colors duration-300 font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                   
                @endif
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

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</x-events-layout>