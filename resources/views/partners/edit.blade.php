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
                    <a href="{{ route('partners.index') }}" class="flex items-center justify-center w-10 h-10 rounded-xl glass-card hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-logo-green/10">
                        <div class="w-2 h-2 rounded-full bg-logo-green"></div>
                        <span class="text-logo-forest/70 text-sm font-medium">Modifier partenaire</span>
                    </div>
                </div>

                <h1 class="text-4xl font-bold mb-4">
                    <span class="bg-gradient-to-r from-logo-green via-logo-teal to-logo-forest bg-clip-text text-transparent">
                        Modifier {{ $partner->name }}
                    </span>
                </h1>
                <p class="text-logo-forest/60 text-lg max-w-xl mx-auto">
                    Mettez à jour les informations de votre partenaire
                </p>
            </div>

            <!-- Formulaire réorganisé -->
            <form action="{{ route('partners.update', $partner) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Étape 1: Identité -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold">
                            1
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-logo-forest">Identité du partenaire</h2>
                            <p class="text-logo-forest/50 text-sm">Définissez l'identité de votre partenaire</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <!-- Nom -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-logo-forest mb-2">
                                Nom du partenaire *
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $partner->name) }}"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                placeholder="Ex: Association Verte"
                                required
                            >
                            <x-input-error :messages="$errors->get('name')" class="mt-1" />
                        </div>

                        <!-- Type -->
                        <div>
                            <label for="type" class="block text-sm font-semibold text-logo-forest mb-2">
                                Type de partenaire *
                            </label>
                            <select
                                name="type"
                                id="type"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                required
                            >
                                <option value="">Sélectionnez un type</option>
                                <option value="company" {{ old('type', $partner->type) == 'company' ? 'selected' : '' }}>Entreprise</option>
                                <option value="association" {{ old('type', $partner->type) == 'association' ? 'selected' : '' }}>Association</option>
                                <option value="sponsor" {{ old('type', $partner->type) == 'sponsor' ? 'selected' : '' }}>Sponsor</option>
                                <option value="ngo" {{ old('type', $partner->type) == 'ngo' ? 'selected' : '' }}>ONG</option>
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-1" />
                        </div>

                        <!-- Logo -->
                        <div>
                            <label for="logo" class="block text-sm font-semibold text-logo-forest mb-2">
                                Logo
                            </label>
                            @if($partner->logo)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" class="w-20 h-20 object-cover rounded-lg border border-logo-forest/20">
                                </div>
                            @endif
                            <input
                                type="file"
                                name="logo"
                                id="logo"
                                accept="image/*"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-logo-green file:text-white hover:file:bg-logo-teal transition-all duration-300"
                            >
                            <p class="text-logo-forest/40 text-sm mt-1">Formats acceptés: JPEG, PNG, JPG, GIF. Taille max: 2MB. Laissez vide pour garder l'image actuelle.</p>
                            <x-input-error :messages="$errors->get('logo')" class="mt-1" />
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-logo-forest mb-2">
                                Description
                            </label>
                            <textarea
                                name="description"
                                id="description"
                                rows="4"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300 resize-none"
                                placeholder="Décrivez votre partenaire..."
                            >{{ old('description', $partner->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-1" />
                        </div>
                    </div>
                </div>

                <!-- Étape 2: Contact -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-logo-teal to-logo-forest text-white font-semibold">
                            2
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-logo-forest">Informations de contact</h2>
                            <p class="text-logo-forest/50 text-sm">Coordonnées du partenaire</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-logo-forest mb-2">
                                Email *
                            </label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email', $partner->email) }}"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                placeholder="contact@partenaire.com"
                                required
                            >
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                        </div>

                        <!-- Téléphone -->
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-logo-forest mb-2">
                                Téléphone
                            </label>
                            <input
                                type="text"
                                name="phone"
                                id="phone"
                                value="{{ old('phone', $partner->phone) }}"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                placeholder="+216 XX XXX XXX"
                            >
                            <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                        </div>

                        <!-- Site web -->
                        <div>
                            <label for="website" class="block text-sm font-semibold text-logo-forest mb-2">
                                Site web
                            </label>
                            <input
                                type="url"
                                name="website"
                                id="website"
                                value="{{ old('website', $partner->website) }}"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                placeholder="https://www.partenaire.com"
                            >
                            <x-input-error :messages="$errors->get('website')" class="mt-1" />
                        </div>

                        <!-- Adresse -->
                        <div>
                            <label for="address" class="block text-sm font-semibold text-logo-forest mb-2">
                                Adresse
                            </label>
                            <input
                                type="text"
                                name="address"
                                id="address"
                                value="{{ old('address', $partner->address) }}"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest placeholder-logo-forest/40 focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                placeholder="123 Rue de la Nature, Ville"
                            >
                            <x-input-error :messages="$errors->get('address')" class="mt-1" />
                        </div>
                    </div>
                </div>

                <!-- Étape 3: Partenariat -->
                <div class="glass-card rounded-2xl p-6 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-r from-logo-forest to-logo-green text-white font-semibold">
                            3
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-logo-forest">Détails du partenariat</h2>
                            <p class="text-logo-forest/50 text-sm">Période et statut du partenariat</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Date de début -->
                        <div>
                            <label for="partnership_start_date" class="block text-sm font-semibold text-logo-forest mb-2">
                                Date de début *
                            </label>
                            <input
                                type="date"
                                name="partnership_start_date"
                                id="partnership_start_date"
                                value="{{ old('partnership_start_date', $partner->partnership_start_date?->format('Y-m-d')) }}"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                                required
                            >
                            <x-input-error :messages="$errors->get('partnership_start_date')" class="mt-1" />
                        </div>

                        <!-- Date de fin -->
                        <div>
                            <label for="partnership_end_date" class="block text-sm font-semibold text-logo-forest mb-2">
                                Date de fin
                            </label>
                            <input
                                type="date"
                                name="partnership_end_date"
                                id="partnership_end_date"
                                value="{{ old('partnership_end_date', $partner->partnership_end_date?->format('Y-m-d')) }}"
                                class="w-full px-4 py-3 rounded-xl bg-white/70 border border-logo-forest/20 text-logo-forest focus:outline-none focus:ring-2 focus:ring-logo-green/30 focus:border-logo-green transition-all duration-300"
                            >
                            <p class="text-logo-forest/40 text-sm mt-1">Laissez vide si le partenariat est permanent</p>
                            <x-input-error :messages="$errors->get('partnership_end_date')" class="mt-1" />
                        </div>
                    </div>

                    <!-- Statut -->
                    <div class="mt-5">
                        <label class="block text-sm font-semibold text-logo-forest mb-3">
                            Statut du partenariat *
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @php
                                $statuses = [
                                    'active' => ['label' => 'Actif', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'green'],
                                    'inactive' => ['label' => 'Inactif', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'gray'],
                                    'in_progress' => ['label' => 'En cours', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'blue'],
                                    'finished' => ['label' => 'Terminé', 'icon' => 'M5 13l4 4L19 7', 'color' => 'teal']
                                ];
                            @endphp

                            @foreach($statuses as $value => $status)
                            <label class="cursor-pointer">
                                <input
                                    type="radio"
                                    name="status"
                                    value="{{ $value }}"
                                    class="sr-only peer"
                                    {{ old('status', $partner->status) == $value ? 'checked' : '' }}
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
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 pt-8">
                    <a href="{{ route('partners.index') }}" class="flex items-center gap-2 px-6 py-3 rounded-xl bg-white/50 border border-logo-forest/20 text-logo-forest hover:bg-logo-forest/5 transition-all duration-300 font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Annuler
                    </a>

                    <button type="submit" class="flex items-center gap-2 px-8 py-3 rounded-xl bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold hover:shadow-lg hover:shadow-logo-green/20 transition-all duration-300">
                        <span>Mettre à jour</span>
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
</x-events-layout>
