<x-events-layout>
    <div class="min-h-screen py-12 bg-gradient-to-br from-logo-green/5 to-logo-teal/5">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header amélioré -->
            <div class="glass-card rounded-3xl p-8 mb-8 relative overflow-hidden">
                <!-- Background gradient -->
                <div class="absolute inset-0 bg-gradient-to-r from-logo-green/10 to-logo-teal/10"></div>
                <div class="relative z-10">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('events.show', $event) }}" 
                           class="group p-3 rounded-2xl glass-card hover:bg-logo-green/20 transition-all duration-300 hover:scale-105">
                            <svg class="w-5 h-5 text-logo-teal group-hover:text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-3xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                                Modifier l'Événement
                            </h1>
                            <p class="text-logo-forest/70 mt-2">Actualisez les informations de "{{ $event->title }}"</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulaire amélioré -->
            <div class="glass-card rounded-3xl p-8">
                <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PUT')
                    
                    <!-- Section Image améliorée -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-2 h-8 bg-gradient-to-b from-logo-green to-logo-teal rounded-full"></div>
                            <h2 class="text-xl font-bold text-logo-forest">Image de l'événement</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
                            <!-- Aperçu de l'image actuelle -->
                            <div class="space-y-4">
                                <label class="block text-sm font-semibold text-logo-forest">Image actuelle</label>
                                <div class="glass-effect rounded-2xl p-6 text-center group hover:scale-105 transition-transform duration-300">
                                    <div class="w-full h-64 rounded-xl overflow-hidden border-2 border-logo-green/30 group-hover:border-logo-green/50 transition-colors duration-300">
                                        <img src="{{ $event->image_url }}" 
                                             alt="{{ $event->title }}" 
                                             class="w-full h-full object-cover"
                                             id="currentImagePreview">
                                    </div>
                                    <p class="text-sm text-logo-forest/60 mt-3">
                                        Image actuellement affichée
                                    </p>
                                </div>
                            </div>

                            <!-- Upload de nouvelle image -->
                            <div class="space-y-4">
                                <label class="block text-sm font-semibold text-logo-forest">Changer l'image</label>
                                
                                <!-- Zone de drop améliorée -->
                                <div class="border-2 border-dashed border-logo-teal/30 rounded-2xl p-8 text-center hover:border-logo-teal/50 transition-all duration-300 cursor-pointer bg-white/5 group"
                                     id="dropZone">
                                    <input type="file" 
                                           name="image" 
                                           id="image" 
                                           class="hidden" 
                                           accept="image/*">
                                    <div class="space-y-4">
                                        <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-logo-teal/20 to-logo-green/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                            <svg class="w-8 h-8 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-logo-forest font-medium text-lg">Glissez-déposez votre image</p>
                                            <p class="text-sm text-logo-forest/60 mt-2">ou <span class="text-logo-green font-semibold">cliquez pour parcourir</span></p>
                                        </div>
                                        <div class="flex items-center justify-center gap-2 text-xs text-logo-forest/50">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            PNG, JPG, JPEG jusqu'à 5MB
                                        </div>
                                    </div>
                                </div>

                                <!-- Aperçu de la nouvelle image -->
                                <div class="hidden" id="newImagePreviewContainer">
                                    <label class="block text-sm font-semibold text-logo-forest mb-3">Aperçu de la nouvelle image</label>
                                    <div class="glass-effect rounded-2xl p-6 group hover:scale-105 transition-transform duration-300">
                                        <div class="w-full h-48 rounded-xl overflow-hidden border-2 border-logo-green/50">
                                            <img id="newImagePreview" class="w-full h-full object-cover">
                                        </div>
                                        <button type="button" 
                                                onclick="removeNewImage()" 
                                                class="mt-4 px-4 py-2 bg-red-500/10 text-red-600 rounded-lg hover:bg-red-500/20 transition-all duration-300 flex items-center justify-center w-full text-sm font-medium">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Supprimer cette image
                                        </button>
                                    </div>
                                </div>

                                <x-input-error :messages="$errors->get('image')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <!-- Informations principales -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-2 h-8 bg-gradient-to-b from-logo-teal to-logo-dark-teal rounded-full"></div>
                            <h2 class="text-xl font-bold text-logo-forest">Informations principales</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Titre -->
                            <div class="md:col-span-2">
                                <label for="title" class="block text-sm font-semibold text-logo-forest mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Titre de l'événement
                                </label>
                                <input 
                                    id="title" 
                                    name="title" 
                                    type="text" 
                                    class="input-glass w-full px-4 py-4 rounded-xl text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/50 transition-all duration-300 text-lg font-medium"
                                    value="{{ old('title', $event->title) }}" 
                                    placeholder="Ex: Nettoyage des plages écologique" 
                                    required
                                />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label for="description" class="block text-sm font-semibold text-logo-forest mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                    </svg>
                                    Description
                                </label>
                                <textarea 
                                    id="description" 
                                    name="description" 
                                    rows="5" 
                                    class="input-glass w-full px-4 py-4 rounded-xl text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/50 transition-all duration-300 resize-none"
                                    placeholder="Décrivez votre événement, ses objectifs écologiques, son impact..."
                                    required
                                >{{ old('description', $event->description) }}</textarea>
                                <div class="flex justify-between items-center mt-2">
                                    <x-input-error :messages="$errors->get('description')" />
                                    <span class="text-xs text-logo-forest/50">{{ strlen(old('description', $event->description)) }} caractères</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails pratiques -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-2 h-8 bg-gradient-to-b from-logo-lime to-logo-green rounded-full"></div>
                            <h2 class="text-xl font-bold text-logo-forest">Détails pratiques</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Date -->
                            <div>
                                <label for="date" class="block text-sm font-semibold text-logo-forest mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-logo-lime" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    Date et heure
                                </label>
                                <input 
                                    id="date" 
                                    name="date" 
                                    type="datetime-local" 
                                    class="input-glass w-full px-4 py-3 rounded-xl text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/50 transition-all duration-300"
                                    value="{{ old('date', $event->date->format('Y-m-d\TH:i')) }}" 
                                    required
                                />
                                <x-input-error :messages="$errors->get('date')" class="mt-2" />
                            </div>

                            <!-- Lieu -->
                            <div>
                                <label for="location" class="block text-sm font-semibold text-logo-forest mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-logo-dark-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Lieu
                                </label>
                                <input 
                                    id="location" 
                                    name="location" 
                                    type="text" 
                                    class="input-glass w-full px-4 py-3 rounded-xl text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/50 transition-all duration-300"
                                    value="{{ old('location', $event->location) }}" 
                                    placeholder="Ex: Plage de Sousse, Tunisie" 
                                    required
                                />
                                <x-input-error :messages="$errors->get('location')" class="mt-2" />
                            </div>

                            <!-- Capacité -->
                            <div>
                                <label for="capacity" class="block text-sm font-semibold text-logo-forest mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-logo-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Capacité maximale
                                </label>
                                <input 
                                    id="capacity" 
                                    name="capacity" 
                                    type="number" 
                                    class="input-glass w-full px-4 py-3 rounded-xl text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/50 transition-all duration-300"
                                    value="{{ old('capacity', $event->capacity) }}" 
                                    placeholder="50" 
                                    min="1"
                                    required
                                />
                                <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
                            </div>

                            <!-- Catégorie -->
                            <div>
                                <label for="category_id" class="block text-sm font-semibold text-logo-forest mb-3 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                    Catégorie
                                </label>
                                <select 
                                    name="category_id" 
                                    id="category_id"
                                    class="input-glass w-full px-4 py-3 rounded-xl text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/50 transition-all duration-300 appearance-none"
                                    required
                                >
                                    <option value="">Sélectionnez une catégorie</option>
                                    @foreach($categories as $category)
                                        <option 
                                            value="{{ $category->id }}" 
                                            {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}
                                            style="color: {{ $category->color }}"
                                        >
                                            {{ $category->icon }} {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <!-- Statut (UNIQUEMENT pour les admins) -->
                    @auth
                        @if(auth()->user()->isAdmin())
                        <div class="space-y-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-2 h-8 bg-gradient-to-b from-logo-dark-teal to-logo-forest rounded-full"></div>
                                <h2 class="text-xl font-bold text-logo-forest">Statut de publication</h2>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                @php
                                    $statuses = [
                                        'draft' => ['label' => 'Brouillon', 'icon' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z', 'color' => 'gray'],
                                        'published' => ['label' => 'Publié', 'icon' => 'M5 13l4 4L19 7', 'color' => 'green'],
                                        'cancelled' => ['label' => 'Annulé', 'icon' => 'M6 18L18 6M6 6l12 12', 'color' => 'red'],
                                        'completed' => ['label' => 'Terminé', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'blue']
                                    ];
                                @endphp

                                @foreach($statuses as $value => $status)
                                <label class="cursor-pointer group">
                                    <input 
                                        type="radio" 
                                        name="status" 
                                        value="{{ $value }}" 
                                        class="sr-only peer" 
                                        {{ old('status', $event->status) == $value ? 'checked' : '' }}
                                    >
                                    <div class="p-4 rounded-xl border-2 border-transparent bg-white/50 peer-checked:border-logo-green peer-checked:bg-logo-green/5 group-hover:bg-white/70 transition-all duration-200 h-full">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-{{ $status['color'] }}-500 flex items-center justify-center text-white group-hover:scale-110 transition-transform duration-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $status['icon'] }}"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <span class="font-semibold text-sm text-logo-forest block">{{ $status['label'] }}</span>
                                                <span class="text-xs text-logo-forest/60">
                                                    @if($value == 'draft') Non visible
                                                    @elseif($value == 'published') Visible public
                                                    @elseif($value == 'cancelled') Événement annulé
                                                    @else Terminé
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>
                        @endif
                    @endauth

                    <!-- Actions -->
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-8 mt-8 border-t border-logo-forest/20">
                        <div class="flex items-center gap-2 text-logo-forest/60 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Dernière modification : {{ $event->updated_at->diffForHumans() }}
                        </div>
                        
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('events.show', $event) }}" 
                               class="px-6 py-3 rounded-xl bg-white/50 border border-logo-forest/20 text-logo-forest hover:bg-logo-forest/5 transition-all duration-300 font-medium flex items-center justify-center hover:scale-105">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Annuler
                            </a>
                            
                            <button type="submit" 
                                    class="px-8 py-3 rounded-xl bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold hover:shadow-lg hover:shadow-logo-green/20 transition-all duration-300 flex items-center justify-center hover:scale-105">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                @auth
                                    {{ auth()->user()->isAdmin() ? 'Mettre à jour l\'événement' : 'Soumettre les modifications' }}
                                @else
                                    Mettre à jour l'événement
                                @endauth
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Gestion de l'upload d'image améliorée
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('image');
        const newImagePreview = document.getElementById('newImagePreview');
        const newImagePreviewContainer = document.getElementById('newImagePreviewContainer');
        const currentImagePreview = document.getElementById('currentImagePreview');

        // Click sur la zone de drop
        dropZone.addEventListener('click', () => fileInput.click());

        // Changement de fichier avec validation
        fileInput.addEventListener('change', function(e) {
            handleImageSelection(this.files[0]);
        });

        // Drag and drop
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.classList.add('border-logo-green', 'bg-logo-green/10', 'scale-105');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.classList.remove('border-logo-green', 'bg-logo-green/10', 'scale-105');
            }, false);
        });

        dropZone.addEventListener('drop', function(e) {
            const files = e.dataTransfer.files;
            if (files && files[0]) {
                handleImageSelection(files[0]);
            }
        });

        function handleImageSelection(file) {
            if (!file) return;

            // Validation du type de fichier
            if (!file.type.match('image.*')) {
                alert('Veuillez sélectionner une image valide (PNG, JPG, JPEG)');
                return;
            }

            // Validation de la taille (5MB max)
            if (file.size > 5 * 1024 * 1024) {
                alert('L\'image ne doit pas dépasser 5MB');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                newImagePreview.src = e.target.result;
                newImagePreviewContainer.classList.remove('hidden');
                dropZone.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }

        // Supprimer la nouvelle image
        function removeNewImage() {
            fileInput.value = '';
            newImagePreviewContainer.classList.add('hidden');
            dropZone.classList.remove('hidden');
        }

        // Compteur de caractères pour la description
        const descriptionTextarea = document.getElementById('description');
        descriptionTextarea.addEventListener('input', function() {
            const charCount = this.value.length;
            const counter = this.parentElement.querySelector('.text-xs');
            if (counter) {
                counter.textContent = charCount + ' caractères';
                
                // Changer la couleur si approche de la limite
                if (charCount > 500) {
                    counter.classList.add('text-orange-500');
                } else {
                    counter.classList.remove('text-orange-500');
                }
            }
        });
    </script>

    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
        }
        
        .input-glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: all 0.3s ease;
        }
        
        .input-glass:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(124, 179, 66, 0.5);
            box-shadow: 0 0 0 3px rgba(124, 179, 66, 0.1);
            transform: translateY(-2px);
        }
        
        .input-glass:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(124, 179, 66, 0.3);
        }
    </style>
</x-events-layout>