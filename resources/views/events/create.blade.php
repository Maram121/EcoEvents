<x-events-layout>
    <div class="min-h-screen py-12 relative overflow-hidden">
        <!-- Background Elements plus subtils -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute w-80 h-80 bg-gradient-to-br from-logo-green/15 to-logo-teal/15 rounded-full blur-3xl animate-float-slow" style="top: 15%; left: -5%;"></div>
            <div class="absolute w-60 h-60 bg-gradient-to-br from-logo-teal/10 to-logo-forest/10 rounded-full blur-2xl animate-float-reverse" style="top: 65%; right: -3%;"></div>
        </div>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Header simplifié -->
            <div class="text-center mb-12">
                <div class="flex items-center justify-center gap-3 mb-6">
                    <a href="{{ route('events.index') }}" class="flex items-center justify-center w-10 h-10 rounded-xl glass-card hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-logo-green/10">
                        <div class="w-2 h-2 rounded-full bg-logo-green"></div>
                        <span class="text-logo-forest/70 text-sm font-medium">Nouvel événement</span>
                    </div>
                </div>
                
                <h1 class="text-4xl font-bold mb-4">
                    <span class="bg-gradient-to-r from-logo-green via-logo-teal to-logo-forest bg-clip-text text-transparent">
                        Créer un Événement
                    </span>
                </h1>
                <p class="text-logo-forest/60 text-lg max-w-xl mx-auto">
                    Donnez vie à votre vision écologique et mobilisez votre communauté
                </p>
            </div>

            <!-- Formulaire réorganisé -->
            <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <!-- Étape 1: Identité -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold">
                            1
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-logo-forest">Identité de l'événement</h2>
                            <p class="text-logo-forest/50 text-sm">Définissez l'essence de votre événement</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <!-- Image de l'événement -->
                        <div>
                            <label for="image" class="block text-sm font-semibold text-logo-forest mb-2">
                                Image de l'événement
                            </label>
                            <div class="space-y-4">
                                <!-- Zone de drop -->
                                <div 
                                    id="drop-zone" 
                                    class="border-2 border-dashed border-logo-forest/20 rounded-xl p-8 text-center transition-all duration-300 hover:border-logo-green/40 hover:bg-logo-green/5 cursor-pointer"
                                >
                                    <div class="max-w-xs mx-auto">
                                        <svg class="w-12 h-12 mx-auto text-logo-forest/40 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="text-logo-forest/60 mb-2">
                                            <span class="font-medium text-logo-green">Cliquez pour uploader</span> ou glissez-déposez
                                        </p>
                                        <p class="text-xs text-logo-forest/40">
                                            PNG, JPG, WEBP jusqu'à 5MB
                                        </p>
                                    </div>
                                    <input 
                                        type="file" 
                                        name="image" 
                                        id="image"
                                        accept="image/*"
                                        class="hidden"
                                    >
                                </div>

                                <!-- Aperçu de l'image -->
                                <div id="image-preview" class="hidden">
                                    <div class="flex items-center gap-4 p-4 bg-white/50 rounded-xl border border-logo-green/20">
                                        <img id="preview-img" class="w-16 h-16 object-cover rounded-lg" src="" alt="Aperçu">
                                        <div class="flex-1">
                                            <p id="file-name" class="font-medium text-logo-forest text-sm"></p>
                                            <p id="file-size" class="text-logo-forest/50 text-xs"></p>
                                        </div>
                                        <button 
                                            type="button" 
                                            id="remove-image" 
                                            class="p-2 text-logo-forest/50 hover:text-red-500 transition-colors"
                                        >
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('image')" class="mt-1" />
                        </div>

                        <!-- Titre -->
                        <div>
                            <label for="title" class="block text-sm font-semibold text-logo-forest mb-2">
                                Titre de l'événement *
                            </label>
                            <input 
                                type="text" 
                                name="title" 
                                id="title"
                                value="{{ old('title') }}"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                placeholder="Ex: Nettoyage des plages de Sousse"
                                required
                            >
                            <x-input-error :messages="$errors->get('title')" class="mt-1" />
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-logo-forest mb-2">
                                Description *
                            </label>
                            <textarea 
                                name="description" 
                                id="description"
                                rows="4"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300 resize-none"
                                placeholder="Décrivez votre événement, ses objectifs et son impact..."
                                required
                            >{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-1" />
                        </div>
                    </div>
                </div>

<!-- Étape 1.5: Catégorie -->
<div class="glass-card rounded-2xl p-6 transition-all duration-300">
    <div class="flex items-center gap-4 mb-6">
        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold">
            1.5
        </div>
        <div>
            <h2 class="text-xl font-bold text-logo-forest">Catégorie</h2>
            <p class="text-logo-forest/50 text-sm">Choisissez la catégorie de votre événement</p>
        </div>
    </div>

    <div>
        <label for="category_id" class="block text-sm font-semibold text-logo-forest mb-2">
            Catégorie *
        </label>
        <select 
            name="category_id" 
            id="category_id"
            class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300 appearance-none"
            required
        >
            <option value="">Sélectionnez une catégorie</option>
            @foreach($categories as $category)
                <option 
                    value="{{ $category->id }}" 
                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                    style="color: {{ $category->color }}"
                >
                    {{ $category->icon }} {{ $category->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
    </div>
</div>

                <!-- Étape 2: Détails -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-logo-teal to-logo-forest text-white font-semibold">
                            2
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-logo-forest">Détails pratiques</h2>
                            <p class="text-logo-forest/50 text-sm">Organisez les aspects logistiques</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Date -->
                        <div>
                            <label for="date" class="block text-sm font-semibold text-logo-forest mb-2">
                                Date et heure *
                            </label>
                            <input 
                                type="datetime-local" 
                                name="date" 
                                id="date"
                                value="{{ old('date') }}"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                required
                            >
                            <x-input-error :messages="$errors->get('date')" class="mt-1" />
                        </div>

                        <!-- Lieu -->
                        <div>
                            <label for="location" class="block text-sm font-semibold text-logo-forest mb-2">
                                Lieu *
                            </label>
                            <input 
                                type="text" 
                                name="location" 
                                id="location"
                                value="{{ old('location') }}"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                placeholder="Ex: Plage de Sousse"
                                required
                            >
                            <x-input-error :messages="$errors->get('location')" class="mt-1" />
                        </div>

                        <!-- Capacité -->
                        <div class="md:col-span-2">
                            <label for="capacity" class="block text-sm font-semibold text-logo-forest mb-2">
                                Capacité maximale
                            </label>
                            <input 
                                type="number" 
                                name="capacity" 
                                id="capacity"
                                value="{{ old('capacity') }}"
                                class="w-full max-w-xs px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                placeholder="50"
                                min="1"
                            >
                            <p class="text-logo-forest/40 text-sm mt-1">Laissez vide pour un événement sans limite</p>
                            <x-input-error :messages="$errors->get('capacity')" class="mt-1" />
                        </div>
                    </div>
                </div>

                <!-- Étape 3: Statut (UNIQUEMENT pour les admins) -->
@auth
    @if(auth()->user()->isAdmin())
    <div class="glass-card rounded-2xl p-6 transition-all duration-300">
        <div class="flex items-center gap-4 mb-6">
            <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-logo-forest to-logo-green text-white font-semibold">
                3
            </div>
            <div>
                <h2 class="text-xl font-bold text-logo-forest">Statut de publication</h2>
                <p class="text-logo-forest/50 text-sm">Choisissez la visibilité</p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @php
                $statuses = [
                    'draft' => ['label' => 'Brouillon', 'icon' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z', 'color' => 'gray'],
                    'published' => ['label' => 'Publié', 'icon' => 'M5 13l4 4L19 7', 'color' => 'green'],
                    'cancelled' => ['label' => 'Annulé', 'icon' => 'M6 18L18 6M6 6l12 12', 'color' => 'red'],
                    'completed' => ['label' => 'Terminé', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'blue']
                ];
            @endphp

            @foreach($statuses as $value => $status)
            <label class="cursor-pointer">
                <input 
                    type="radio" 
                    name="status" 
                    value="{{ $value }}" 
                    class="sr-only peer" 
                    {{ old('status', 'draft') == $value ? 'checked' : '' }}
                >
                <div class="p-4 rounded-xl border-2 border-transparent bg-white/50 peer-checked:border-logo-green peer-checked:bg-logo-green/5 transition-all duration-200 hover:bg-white/70">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-{{ $status['color'] }}-500 flex items-center justify-center text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $status['icon'] }}"/>
                            </svg>
                        </div>
                        <span class="font-medium text-sm text-logo-forest">{{ $status['label'] }}</span>
                    </div>
                </div>
            </label>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('status')" class="mt-3" />
    </div>
    @endif
@endauth

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 pt-8">
                    <a href="{{ route('events.index') }}" class="flex items-center gap-2 px-6 py-3 rounded-xl bg-white/50 border border-logo-forest/20 text-logo-forest hover:bg-logo-forest/5 transition-all duration-300 font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Annuler
                    </a>
                    
                    <button type="submit" class="flex items-center gap-2 px-8 py-3 rounded-xl bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold hover:shadow-lg hover:shadow-logo-green/20 transition-all duration-300">
                        <span>
                            @auth
                                {{ auth()->user()->isAdmin() ? 'Créer l\'événement' : 'Soumettre pour approbation' }}
                            @else
                                Créer l'événement
                            @endauth
                        </span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </div>
            </form>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropZone = document.getElementById('drop-zone');
            const fileInput = document.getElementById('image');
            const imagePreview = document.getElementById('image-preview');
            const previewImg = document.getElementById('preview-img');
            const fileName = document.getElementById('file-name');
            const fileSize = document.getElementById('file-size');
            const removeButton = document.getElementById('remove-image');

            // Gestion du clic sur la zone de drop
            dropZone.addEventListener('click', () => fileInput.click());

            // Gestion du changement de fichier
            fileInput.addEventListener('change', handleFileSelect);

            // Gestion du drag and drop
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, unhighlight, false);
            });

            function highlight() {
                dropZone.classList.add('border-logo-green', 'bg-logo-green/10');
            }

            function unhighlight() {
                dropZone.classList.remove('border-logo-green', 'bg-logo-green/10');
            }

            dropZone.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                fileInput.files = files;
                handleFileSelect();
            }

            function handleFileSelect() {
                const file = fileInput.files[0];
                
                if (file) {
                    // Vérification du type de fichier
                    if (!file.type.match('image.*')) {
                        alert('Veuillez sélectionner une image valide (PNG, JPG, WEBP)');
                        return;
                    }

                    // Vérification de la taille (5MB max)
                    if (file.size > 5 * 1024 * 1024) {
                        alert('L\'image ne doit pas dépasser 5MB');
                        return;
                    }

                    // Affichage de l'aperçu
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        fileName.textContent = file.name;
                        fileSize.textContent = formatFileSize(file.size);
                        imagePreview.classList.remove('hidden');
                        dropZone.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            }

            // Gestion de la suppression de l'image
            removeButton.addEventListener('click', function() {
                fileInput.value = '';
                imagePreview.classList.add('hidden');
                dropZone.classList.remove('hidden');
            });

            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }
        });
    </script>
</x-events-layout>