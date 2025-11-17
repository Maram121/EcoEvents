<x-events-layout>
    <div class="min-h-screen py-12 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute w-80 h-80 bg-gradient-to-br from-logo-green/15 to-logo-teal/15 rounded-full blur-3xl animate-float-slow" style="top: 15%; left: -5%;"></div>
            <div class="absolute w-60 h-60 bg-gradient-to-br from-logo-teal/10 to-logo-forest/10 rounded-full blur-2xl animate-float-reverse" style="top: 65%; right: -3%;"></div>
        </div>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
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
                        <span class="text-logo-forest/70 text-sm font-medium">Nouvelle ressource</span>
                    </div>
                </div>
                
                <h1 class="text-4xl font-bold mb-4">
                    <span class="bg-gradient-to-r from-logo-green via-logo-teal to-logo-forest bg-clip-text text-transparent">
                        Ajouter une Ressource
                    </span>
                </h1>
                <p class="text-logo-forest/60 text-lg max-w-xl mx-auto">
                    Partagez vos documents, images ou vidéos pour enrichir notre bibliothèque écologique
                </p>
            </div>

            <!-- Formulaire -->
            <form action="{{ route('resources.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <!-- Étape 1: Informations de base -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold">
                            1
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-logo-forest">Informations de la ressource</h2>
                            <p class="text-logo-forest/50 text-sm">Définissez le contenu et la description</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <!-- Titre -->
                        <div>
                            <label for="title" class="block text-sm font-semibold text-logo-forest mb-2">
                                Titre de la ressource *
                            </label>
                            <input 
                                type="text" 
                                name="title" 
                                id="title"
                                value="{{ old('title') }}"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                placeholder="Ex: Guide du recyclage en Tunisie"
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
                                placeholder="Décrivez le contenu de votre ressource et son utilité..."
                                required
                            >{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-1" />
                        </div>
                    </div>
                </div>

                <!-- Étape 2: Fichier et catégorie -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-logo-teal to-logo-forest text-white font-semibold">
                            2
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-logo-forest">Contenu et classification</h2>
                            <p class="text-logo-forest/50 text-sm">Ajoutez votre fichier et catégorisez-le</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <!-- Upload de fichier -->
                        <div>
                            <label for="file" class="block text-sm font-semibold text-logo-forest mb-2">
                                Fichier à télécharger *
                            </label>
                            <div class="space-y-4">
                                <!-- Zone de drop -->
                                <div 
                                    id="drop-zone" 
                                    class="border-2 border-dashed border-logo-forest/20 rounded-xl p-8 text-center transition-all duration-300 hover:border-logo-green/40 hover:bg-logo-green/5 cursor-pointer"
                                >
                                    <div class="max-w-xs mx-auto">
                                        <svg class="w-12 h-12 mx-auto text-logo-forest/40 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                        <p class="text-logo-forest/60 mb-2">
                                            <span class="font-medium text-logo-green">Cliquez pour uploader</span> ou glissez-déposez
                                        </p>
                                        <p class="text-xs text-logo-forest/40">
                                            Images, PDF, Vidéos jusqu'à 50MB
                                        </p>
                                    </div>
                                    <input 
                                        type="file" 
                                        name="file" 
                                        id="file"
                                        accept="*/*"
                                        class="hidden"
                                        required
                                    >
                                </div>

                                <!-- Aperçu du fichier -->
                                <div id="file-preview" class="hidden">
                                    <div class="flex items-center gap-4 p-4 bg-white/50 rounded-xl border border-logo-green/20">
                                        <div class="w-12 h-12 rounded-lg bg-gradient-to-r from-logo-green to-logo-teal flex items-center justify-center text-white">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <p id="file-name" class="font-medium text-logo-forest text-sm"></p>
                                            <p id="file-size" class="text-logo-forest/50 text-xs"></p>
                                        </div>
                                        <button 
                                            type="button" 
                                            id="remove-file" 
                                            class="p-2 text-logo-forest/50 hover:text-red-500 transition-colors"
                                        >
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('file')" class="mt-1" />
                        </div>

                        <!-- Catégorie -->
                        <div>
                            <label for="category" class="block text-sm font-semibold text-logo-forest mb-2">
                                Catégorie *
                            </label>
                            <select 
                                name="category" 
                                id="category"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                required
                            >
                                <option value="" disabled selected>Choisissez une catégorie</option>
                                <option value="image" {{ old('category') == 'image' ? 'selected' : '' }}>📷 Image</option>
                                <option value="video" {{ old('category') == 'video' ? 'selected' : '' }}>🎬 Vidéo</option>
                                <option value="document" {{ old('category') == 'document' ? 'selected' : '' }}>📄 Document</option>
                                <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>📦 Autre</option>
                            </select>
                            <x-input-error :messages="$errors->get('category')" class="mt-1" />
                        </div>
                    </div>
                </div>

                <!-- Étape 3: Visibilité -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-logo-forest to-logo-green text-white font-semibold">
                            3
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-logo-forest">Paramètres de visibilité</h2>
                            <p class="text-logo-forest/50 text-sm">Choisissez qui peut voir votre ressource</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input 
                                type="radio" 
                                name="is_public" 
                                value="1" 
                                class="sr-only peer" 
                                {{ old('is_public', '1') == '1' ? 'checked' : '' }}
                            >
                            <div class="p-4 rounded-xl border-2 border-transparent bg-white/50 peer-checked:border-logo-green peer-checked:bg-logo-green/5 transition-all duration-200 hover:bg-white/70">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="font-medium text-sm text-logo-forest">Public</span>
                                        <p class="text-logo-forest/50 text-xs">Visible par tous les utilisateurs</p>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input 
                                type="radio" 
                                name="is_public" 
                                value="0" 
                                class="sr-only peer" 
                                {{ old('is_public') == '0' ? 'checked' : '' }}
                            >
                            <div class="p-4 rounded-xl border-2 border-transparent bg-white/50 peer-checked:border-logo-green peer-checked:bg-logo-green/5 transition-all duration-200 hover:bg-white/70">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="font-medium text-sm text-logo-forest">Privé</span>
                                        <p class="text-logo-forest/50 text-xs">Visible uniquement par vous</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('is_public')" class="mt-3" />
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 pt-8">
                    <a href="{{ route('resources.index') }}" class="flex items-center gap-2 px-6 py-3 rounded-xl bg-white/50 border border-logo-forest/20 text-logo-forest hover:bg-logo-forest/5 transition-all duration-300 font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Annuler
                    </a>
                    
                    <button type="submit" class="flex items-center gap-2 px-8 py-3 rounded-xl bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold hover:shadow-lg hover:shadow-logo-green/20 transition-all duration-300">
                        <span>Ajouter la ressource</span>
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
            const fileInput = document.getElementById('file');
            const filePreview = document.getElementById('file-preview');
            const fileName = document.getElementById('file-name');
            const fileSize = document.getElementById('file-size');
            const removeButton = document.getElementById('remove-file');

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
                    // Vérification de la taille (50MB max)
                    if (file.size > 50 * 1024 * 1024) {
                        alert('Le fichier ne doit pas dépasser 50MB');
                        return;
                    }

                    // Affichage de l'aperçu
                    fileName.textContent = file.name;
                    fileSize.textContent = formatFileSize(file.size);
                    filePreview.classList.remove('hidden');
                    dropZone.classList.add('hidden');
                }
            }

            // Gestion de la suppression du fichier
            removeButton.addEventListener('click', function() {
                fileInput.value = '';
                filePreview.classList.add('hidden');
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