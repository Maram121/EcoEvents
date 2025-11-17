@extends('admin.layouts.app')

@section('title', 'Modifier l\'Inscription')
@section('page-title', 'Modifier l\'Inscription')
@section('page-description', 'Mettre à jour les informations de l\'inscription')

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.registrations.update', $registration->id ?? 1) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <!-- Progress Indicator -->
        <div class="glass-effect rounded-xl p-6 shadow-lg">
            <div class="flex items-center justify-between mb-2">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-full flex items-center justify-center font-bold text-sm">1</div>
                    <span class="font-semibold text-gray-800">Participant & Événement</span>
                </div>
                <div class="flex-1 h-1 bg-gray-200 mx-4 rounded-full">
                    <div class="h-full bg-gradient-to-r from-green-500 to-emerald-600 rounded-full" style="width: 33%"></div>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center font-bold text-sm">2</div>
                    <span class="font-medium text-gray-600">Statut</span>
                </div>
                <div class="flex-1 h-1 bg-gray-200 mx-4 rounded-full"></div>
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center font-bold text-sm">3</div>
                    <span class="font-medium text-gray-600">Détails</span>
                </div>
            </div>
        </div>

        <!-- Step 1: Participant & Event -->
        <div class="glass-effect rounded-xl p-8 shadow-lg">
            <div class="flex items-center space-x-3 mb-6">
                <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg flex items-center justify-center font-bold">1</div>
                <h3 class="text-xl font-bold text-gray-800">Participant & Événement</h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        ID Utilisateur
                    </label>
                    <input type="number" name="user_id" value="{{ $registration->user_id ?? '' }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        ID Événement
                    </label>
                    <input type="number" name="event_id" value="{{ $registration->event_id ?? '' }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                </div>
            </div>
        </div>

        <!-- Step 2: Status & Payment -->
        <div class="glass-effect rounded-xl p-8 shadow-lg">
            <div class="flex items-center space-x-3 mb-6">
                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-cyan-600 text-white rounded-lg flex items-center justify-center font-bold">2</div>
                <h3 class="text-xl font-bold text-gray-800">Statut & Paiement</h3>
            </div>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Statut de l'inscription</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="status" value="pending" {{ ($registration->status ?? '') === 'pending' ? 'checked' : '' }} class="peer sr-only" required>
                            <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-yellow-500 peer-checked:bg-yellow-50 hover:border-yellow-300 transition">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                    <span class="font-medium text-gray-800">En attente</span>
                                </div>
                            </div>
                        </label>

                        <label class="relative cursor-pointer">
                            <input type="radio" name="status" value="confirmed" {{ ($registration->status ?? '') === 'confirmed' ? 'checked' : '' }} class="peer sr-only">
                            <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-green-500 peer-checked:bg-green-50 hover:border-green-300 transition">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                    <span class="font-medium text-gray-800">Confirmé</span>
                                </div>
                            </div>
                        </label>

                        <label class="relative cursor-pointer">
                            <input type="radio" name="status" value="cancelled" {{ ($registration->status ?? '') === 'cancelled' ? 'checked' : '' }} class="peer sr-only">
                            <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-red-300 transition">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                    <span class="font-medium text-gray-800">Annulé</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Statut du paiement</label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="payment_status" value="unpaid" {{ ($registration->payment_status ?? '') === 'unpaid' ? 'checked' : '' }} class="peer sr-only" required>
                            <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-red-300 transition">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                    <span class="font-medium text-gray-800">Non payé</span>
                                </div>
                            </div>
                        </label>

                        <label class="relative cursor-pointer">
                            <input type="radio" name="payment_status" value="paid" {{ ($registration->payment_status ?? '') === 'paid' ? 'checked' : '' }} class="peer sr-only">
                            <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-green-500 peer-checked:bg-green-50 hover:border-green-300 transition">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                    <span class="font-medium text-gray-800">Payé</span>
                                </div>
                            </div>
                        </label>

                        <label class="relative cursor-pointer">
                            <input type="radio" name="payment_status" value="refunded" {{ ($registration->payment_status ?? '') === 'refunded' ? 'checked' : '' }} class="peer sr-only">
                            <div class="p-4 border-2 border-gray-200 rounded-lg peer-checked:border-blue-500 peer-checked:bg-blue-50 hover:border-blue-300 transition">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                                    <span class="font-medium text-gray-800">Remboursé</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Additional Details -->
        <div class="glass-effect rounded-xl p-8 shadow-lg">
            <div class="flex items-center space-x-3 mb-6">
                <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-600 text-white rounded-lg flex items-center justify-center font-bold">3</div>
                <h3 class="text-xl font-bold text-gray-800">Détails Supplémentaires</h3>
            </div>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Date d'inscription
                    </label>
                    <input type="date" name="registration_date" value="{{ $registration->registration_date ?? '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                        Notes (optionnel)
                    </label>
                    <textarea name="notes" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition" placeholder="Ajoutez des notes supplémentaires...">{{ $registration->notes ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('admin.registrations.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
                Annuler
            </a>
            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:shadow-lg transition transform hover:scale-105 font-semibold">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection
