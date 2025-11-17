@extends('admin.layouts.app')

@section('title', 'Modifier la Ressource')
@section('page-title', 'Modifier la Ressource')
@section('page-description', 'Mettre à jour les informations de la ressource')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('admin.resources.update', $resource) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Title -->
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Titre *</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $resource->title) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                           placeholder="Entrez le titre de la ressource" required>
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors resize-none"
                              placeholder="Décrivez la ressource...">{{ old('description', $resource->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Replace File -->
                <div class="md:col-span-2">
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-2">Remplacer le fichier (optionnel)</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-green-400 transition-colors">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label for="file" class="relative cursor-pointer bg-white rounded-md font-medium text-green-600 hover:text-green-500 focus-within:outline-none">
                                    <span>Télécharger un nouveau fichier</span>
                                    <input type="file" name="file" id="file" class="sr-only">
                                </label>
                                <p class="pl-1">ou glisser-déposer</p>
                            </div>
                            <p class="text-xs text-gray-500">Images, vidéos, documents jusqu'à 10MB</p>
                        </div>
                    </div>
                    @error('file')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current File Preview -->
                @if($resource->file_path)
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fichier actuel</label>
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <div class="flex items-center space-x-4">
                            @if($resource->category === 'image')
                                <img src="{{ asset('storage/' . $resource->file_path) }}"
                                     alt="{{ $resource->title }}"
                                     class="h-16 w-16 object-cover rounded-lg border border-gray-300">

                            @elseif($resource->category === 'video')
                                <video controls class="h-16 w-16 rounded-lg border border-gray-300" preload="metadata">
                                    <source src="{{ asset('storage/' . $resource->file_path) }}" type="{{ $resource->file_type }}">
                                </video>

                            @elseif($resource->category === 'document')
                                <div class="flex items-center space-x-3">
                                    @if(strtolower($resource->file_type) === 'application/pdf')
                                        <span class="text-2xl">📄</span>
                                    @elseif(strtolower($resource->file_type) === 'text/plain')
                                        <span class="text-2xl">📝</span>
                                    @else
                                        <span class="text-2xl">📄</span>
                                    @endif
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ basename($resource->file_path) }}</p>
                                        <p class="text-xs text-gray-500">{{ strtoupper(pathinfo($resource->file_path, PATHINFO_EXTENSION)) }} • {{ number_format($resource->file_size / 1024, 1) }} KB</p>
                                    </div>
                                </div>

                            @else
                                <div class="flex items-center space-x-3">
                                    <span class="text-2xl">📦</span>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ basename($resource->file_path) }}</p>
                                        <p class="text-xs text-gray-500">{{ strtoupper(pathinfo($resource->file_path, PATHINFO_EXTENSION)) }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Category -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Catégorie *</label>
                    <select name="category" id="category"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors" required>
                        <option value="image" {{ old('category', $resource->category) == 'image' ? 'selected' : '' }}>📷 Image</option>
                        <option value="video" {{ old('category', $resource->category) == 'video' ? 'selected' : '' }}>🎬 Vidéo</option>
                        <option value="document" {{ old('category', $resource->category) == 'document' ? 'selected' : '' }}>📄 Document</option>
                        <option value="other" {{ old('category', $resource->category) == 'other' ? 'selected' : '' }}>📦 Autre</option>
                    </select>
                    @error('category')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- User ID -->
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">Utilisateur (optionnel)</label>
                    <input type="number" name="user_id" id="user_id" value="{{ old('user_id', $resource->user_id) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                           placeholder="ID de l'utilisateur">
                    <p class="mt-1 text-xs text-gray-500">Propriétaire actuel: {{ $resource->user->name ?? 'Inconnu' }} (ID: {{ $resource->user_id }})</p>
                    @error('user_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Public checkbox -->
                <div class="md:col-span-2">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_public" id="is_public" value="1" {{ old('is_public', $resource->is_public) ? 'checked' : '' }}
                               class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="is_public" class="ml-2 block text-sm text-gray-900">
                            Rendre cette ressource publique
                        </label>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Si cochée, la ressource sera visible par tous les utilisateurs</p>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.resources.show', $resource) }}"
                   class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-700 hover:to-emerald-700 transition-colors flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Mettre à jour</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection