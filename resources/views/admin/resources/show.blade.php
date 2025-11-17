@extends('admin.layouts.app')

@section('title', 'Détails de la Ressource')
@section('page-title', 'Détails de la Ressource')
@section('page-description', 'Informations détaillées sur la ressource')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header with Actions -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $resource->title }}</h2>
            <p class="text-gray-600 mt-1">Créée le {{ $resource->created_at->format('d/m/Y à H:i') }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.resources.edit', $resource) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>Modifier</span>
            </a>
            <a href="{{ route('admin.resources.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                Retour à la liste
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Resource Preview -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Aperçu</h3>

                <div class="mb-6">
                    @if($resource->category === 'image' && $resource->file_path)
                        <img src="{{ asset('storage/' . $resource->file_path) }}"
                             alt="{{ $resource->title }}"
                             class="w-full max-h-96 object-contain rounded-lg border border-gray-200">

                    @elseif(strtolower($resource->category) === 'video' && !empty($resource->file_path))
                        <video controls class="w-full max-h-96 rounded-lg border border-gray-200" preload="metadata">
                            <source src="{{ asset('storage/' . $resource->file_path) }}" type="{{ $resource->file_type }}">
                            Votre navigateur ne supporte pas la lecture de vidéos.
                        </video>

                    @elseif($resource->category === 'document')
                        <div class="h-64 flex flex-col items-center justify-center bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                            @if(strtolower($resource->file_type) === 'application/pdf')
                                <div class="text-6xl mb-4">📄</div>
                                <p class="text-lg font-semibold text-gray-700">Document PDF</p>
                            @elseif(strtolower($resource->file_type) === 'text/plain')
                                <div class="text-6xl mb-4">📝</div>
                                <p class="text-lg font-semibold text-gray-700">Fichier texte</p>
                            @elseif(str_contains(strtolower($resource->file_type), 'word') || str_contains(strtolower($resource->file_type), 'document'))
                                <div class="text-6xl mb-4">📄</div>
                                <p class="text-lg font-semibold text-gray-700">Document Word</p>
                            @else
                                <div class="text-6xl mb-4">📄</div>
                                <p class="text-lg font-semibold text-gray-700">Document</p>
                            @endif
                        </div>

                    @else
                        <div class="h-64 flex flex-col items-center justify-center bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                            <div class="text-6xl mb-4">📦</div>
                            <p class="text-lg font-semibold text-gray-700">Fichier {{ ucfirst($resource->category) }}</p>
                        </div>
                    @endif
                </div>

                <!-- Download Button -->
                @if($resource->file_path)
                <div class="text-center">
                    <a href="{{ asset('storage/' . $resource->file_path) }}"
                       download
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-700 hover:to-emerald-700 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Télécharger le fichier
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Resource Details -->
        <div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informations</h3>

                <div class="space-y-4">
                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <p class="text-gray-600 bg-gray-50 rounded-lg p-3">
                            {{ $resource->description ?? 'Aucune description disponible.' }}
                        </p>
                    </div>

                    <!-- Metadata -->
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                @if($resource->category === 'image') bg-blue-100 text-blue-800
                                @elseif($resource->category === 'video') bg-red-100 text-red-800
                                @elseif($resource->category === 'document') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($resource->category) }}
                            </span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Utilisateur</label>
                            <p class="text-gray-900">{{ $resource->user->name ?? 'Utilisateur inconnu' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type de fichier</label>
                            <p class="text-gray-900">{{ $resource->file_type ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Taille du fichier</label>
                            <p class="text-gray-900">
                                @if($resource->file_size)
                                    {{ number_format($resource->file_size / 1024, 1) }} KB
                                @else
                                    N/A
                                @endif
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Visibilité</label>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                {{ $resource->is_public ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $resource->is_public ? 'Public' : 'Privé' }}
                            </span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Téléchargements</label>
                            <p class="text-gray-900">{{ $resource->download_count }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date de création</label>
                            <p class="text-gray-900">{{ $resource->created_at->format('d/m/Y H:i') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dernière modification</label>
                            <p class="text-gray-900">{{ $resource->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Delete Button -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <form action="{{ route('admin.resources.destroy', $resource) }}"
                          method="POST"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette ressource ? Cette action est irréversible.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors flex items-center justify-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            <span>Supprimer la ressource</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection