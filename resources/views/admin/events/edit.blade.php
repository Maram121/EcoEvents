@extends('admin.layouts.app')

@section('title', 'Modifier l\'Événement')
@section('page-title', 'Modifier l\'Événement')
@section('page-description', 'Modifiez les informations de l\'événement')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.events.index') }}" class="group flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-600 hover:text-emerald-700 transition-all duration-300 shadow-sm">
                        <svg class="w-5 h-5 transform group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">
                            Modifier l'Événement
                        </h1>
                        <p class="text-slate-600 mt-1 flex items-center gap-2">
                            <span class="flex w-2 h-2 bg-emerald-400 rounded-full"></span>
                            Modifiez les informations de l'événement
                        </p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium
                        @if($event->status === 'published') bg-emerald-100 text-emerald-800
                        @elseif($event->status === 'pending') bg-amber-100 text-amber-800
                        @elseif($event->status === 'rejected') bg-rose-100 text-rose-800
                        @elseif($event->status === 'cancelled') bg-slate-100 text-slate-800
                        @elseif($event->status === 'completed') bg-blue-100 text-blue-800
                        @else bg-slate-100 text-slate-800
                        @endif">
                        <span class="flex w-2 h-2 rounded-full mr-2
                            @if($event->status === 'published') bg-emerald-500
                            @elseif($event->status === 'pending') bg-amber-500
                            @elseif($event->status === 'rejected') bg-rose-500
                            @elseif($event->status === 'cancelled') bg-slate-500
                            @elseif($event->status === 'completed') bg-blue-500
                            @else bg-slate-500
                            @endif">
                        </span>
                        {{ ucfirst($event->status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="p-6 space-y-8">
                    <!-- Image Section -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Current Image -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-3">
                                Image actuelle
                            </label>
                            <div class="relative group">
                                <div class="aspect-w-16 aspect-h-12 bg-slate-100 rounded-xl overflow-hidden border-2 border-slate-200">
                                    <img src="{{ $event->image_url }}" 
                                         alt="{{ $event->title }}" 
                                         class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-105"
                                         id="currentImagePreview">
                                </div>
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-300 rounded-xl flex items-center justify-center">
                                    <span class="opacity-0 group-hover:opacity-100 text-white text-sm font-medium transition-opacity duration-300">
                                        Image actuelle
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- New Image Upload -->
                        <div>
                            <label for="image" class="block text-sm font-medium text-slate-700 mb-3">
                                Nouvelle image
                                <span class="text-slate-400 text-xs font-normal">(remplacera l'actuelle)</span>
                            </label>
                            <div class="relative">
                                <input type="file" 
                                       name="image" 
                                       id="image" 
                                       class="block w-full text-sm text-slate-600
                                              file:mr-4 file:py-3 file:px-4
                                              file:rounded-xl file:border-0
                                              file:text-sm file:font-semibold
                                              file:bg-emerald-500 file:text-white
                                              hover:file:bg-emerald-600
                                              file:transition-colors file:duration-300
                                              border-2 border-dashed border-slate-300 rounded-xl
                                              hover:border-emerald-400 transition-colors duration-300"
                                       accept="image/*">
                                <div class="absolute inset-0 pointer-events-none flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-300">
                                    <div class="bg-emerald-500 text-white px-3 py-1 rounded-lg text-sm font-medium">
                                        Choisir un fichier
                                    </div>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Title & Description -->
                    <div class="space-y-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-slate-700 mb-2">
                                Titre de l'événement
                            </label>
                            <input 
                                id="title" 
                                name="title" 
                                type="text" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all duration-300 placeholder-slate-400"
                                value="{{ old('title', $event->title) }}" 
                                placeholder="Ex: Nettoyage des plages" 
                            />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-slate-700 mb-2">
                                Description
                            </label>
                            <textarea 
                                id="description" 
                                name="description" 
                                rows="4" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all duration-300 placeholder-slate-400 resize-none"
                                placeholder="Décrivez votre événement..."
                            >{{ old('description', $event->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Details Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Date -->
                        <div>
                            <label for="date" class="block text-sm font-medium text-slate-700 mb-2">
                                Date et heure
                            </label>
                            <input 
                                id="date" 
                                name="date" 
                                type="datetime-local" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all duration-300"
                                value="{{ old('date', $event->date->format('Y-m-d\TH:i')) }}" 
                            />
                            <x-input-error :messages="$errors->get('date')" class="mt-2" />
                        </div>

                        <!-- Location -->
                        <div>
                            <label for="location" class="block text-sm font-medium text-slate-700 mb-2">
                                Lieu
                            </label>
                            <input 
                                id="location" 
                                name="location" 
                                type="text" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all duration-300 placeholder-slate-400"
                                value="{{ old('location', $event->location) }}" 
                                placeholder="Ex: Plage de Sousse" 
                            />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        <!-- Capacity -->
                        <div>
                            <label for="capacity" class="block text-sm font-medium text-slate-700 mb-2">
                                Capacité maximale
                            </label>
                            <input 
                                id="capacity" 
                                name="capacity" 
                                type="number" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all duration-300 placeholder-slate-400"
                                value="{{ old('capacity', $event->capacity) }}" 
                                placeholder="50" 
                                min="1"
                            />
                            <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Status & Rejection Reason -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-slate-700 mb-2">
                                Statut
                            </label>
                            <select name="status" id="status" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all duration-300 appearance-none bg-white">
                                <option value="draft" {{ old('status', $event->status) == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                <option value="pending" {{ old('status', $event->status) == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="published" {{ old('status', $event->status) == 'published' ? 'selected' : '' }}>Publié</option>
                                <option value="cancelled" {{ old('status', $event->status) == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                                <option value="completed" {{ old('status', $event->status) == 'completed' ? 'selected' : '' }}>Terminé</option>
                                <option value="rejected" {{ old('status', $event->status) == 'rejected' ? 'selected' : '' }}>Rejeté</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <!-- Rejection Reason -->
                        <div id="rejection-reason-field" class="{{ $event->status == 'rejected' ? '' : 'hidden' }}">
                            <label for="rejection_reason" class="block text-sm font-medium text-slate-700 mb-2">
                                Raison du rejet
                            </label>
                            <textarea 
                                id="rejection_reason" 
                                name="rejection_reason" 
                                rows="3" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-rose-500 focus:ring-2 focus:ring-rose-200 transition-all duration-300 placeholder-slate-400 resize-none"
                                placeholder="Raison du rejet (si applicable)..."
                            >{{ old('rejection_reason', $event->rejection_reason) }}</textarea>
                            <x-input-error :messages="$errors->get('rejection_reason')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row justify-end gap-3">
                    <a href="{{ route('admin.events.show', $event) }}" 
                       class="inline-flex items-center justify-center px-6 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-white hover:border-slate-400 transition-all duration-300 font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Annuler
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-emerald-500 text-white hover:bg-emerald-600 focus:ring-2 focus:ring-emerald-200 focus:ring-offset-2 transition-all duration-300 font-medium shadow-sm hover:shadow">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Mettre à jour l'événement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Afficher/masquer le champ raison du rejet
    document.getElementById('status').addEventListener('change', function() {
        const rejectionField = document.getElementById('rejection-reason-field');
        if (this.value === 'rejected') {
            rejectionField.classList.remove('hidden');
            // Changer le style du champ quand il est visible
            rejectionField.querySelector('textarea').focus();
        } else {
            rejectionField.classList.add('hidden');
        }
    });

    // Preview de la nouvelle image
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('currentImagePreview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection