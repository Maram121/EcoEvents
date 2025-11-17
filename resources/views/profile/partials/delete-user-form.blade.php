<section class="space-y-6 animate-fade-in">
    <header class="glass-card rounded-2xl p-6 border border-white/20 backdrop-blur-xl">
            
            <div>
                <h2 class="text-2xl font-bold bg-gradient-to-r from-red-600 to-red-700 bg-clip-text text-transparent">
                    {{ __('Supprimer le compte') }}
                </h2>
                <p class="mt-2 text-sm text-logo-forest/70 leading-relaxed">
                    {{ __('Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées. Avant de supprimer votre compte, veuillez télécharger toutes les données ou informations que vous souhaitez conserver.') }}
                </p>
        </div>
    </header>

    <!-- Bouton de suppression -->
    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="relative overflow-hidden group w-full md:w-auto bg-gradient-to-r from-red-500 to-red-600 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 hover:from-red-600 hover:to-red-700 hover:scale-105 hover:shadow-2xl active:scale-95 animate-slide-up"
        style="animation-delay: 100ms"
    >
        <span class="relative z-10 flex items-center justify-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            <span>{{ __('Supprimer le compte') }}</span>
        </span>
        <div class="absolute inset-0 bg-gradient-to-r from-red-600 to-red-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
    </button>

    <!-- Modal de confirmation -->
    <div
        x-data="{ open: @json($errors->userDeletion->isNotEmpty()) }"
        x-show="open"
        x-on:open-modal.window="if ($event.detail === 'confirm-user-deletion') open = true"
        x-on:close.stop="open = false"
        x-on:keydown.escape.window="open = false"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-95"
        x-transition:enter-end="opacity-100 transform scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform scale-100"
        x-transition:leave-end="opacity-0 transform scale-95"
        class="fixed inset-0 overflow-y-auto z-50"
        style="display: none;"
    >
        <div class="flex items-center justify-center min-h-screen p-4">
            <!-- Overlay -->
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"></div>

            <!-- Modal -->
            <div class="relative glass-card rounded-2xl border border-white/20 backdrop-blur-xl w-full max-w-md mx-auto animate-scale-in">
                <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                    @csrf
                    @method('delete')

                    <!-- En-tête du modal -->
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold bg-gradient-to-r from-red-600 to-red-700 bg-clip-text text-transparent">
                            {{ __('Confirmer la suppression') }}
                        </h2>
                    </div>

                    <!-- Message d'avertissement -->
                    <div class="mb-6">
                        <p class="text-sm text-logo-forest/70 leading-relaxed">
                            {{ __('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible. Toutes vos données seront définitivement perdues.') }}
                        </p>
                    </div>

                    <!-- Champ mot de passe -->
                    <div class="mb-6">
                        <label for="delete_password" class="block text-sm font-semibold text-logo-forest mb-2">
                            {{ __('Mot de passe actuel') }}
                        </label>
                        <div class="relative">
                            <input
                                id="delete_password"
                                name="password"
                                type="password"
                                class="glass-input w-full px-4 py-3 rounded-xl border-2 border-white/20 bg-white/5 backdrop-blur-xl text-logo-forest placeholder-logo-forest/40 transition-all duration-300 focus:border-red-500 focus:bg-white/10 focus:scale-[1.02] focus:shadow-lg"
                                placeholder="{{ __('Entrez votre mot de passe') }}"
                                autocomplete="current-password"
                            />
                            <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-red-500/10 to-red-600/10 opacity-0 hover:opacity-100 transition-opacity duration-300 -z-10"></div>
                        </div>
                        @error('password', 'userDeletion')
                            <div class="flex items-center space-x-2 mt-2 text-red-500 animate-shake">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col sm:flex-row gap-3 justify-end">
                        <button
                            type="button"
                            x-on:click="open = false"
                            class="flex-1 sm:flex-none glass-effect px-6 py-3 rounded-xl border border-white/20 text-logo-forest font-medium transition-all duration-300 hover:bg-white/10 hover:scale-105 hover:shadow-lg"
                        >
                            <span class="flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                <span>{{ __('Annuler') }}</span>
                            </span>
                        </button>

                        <button
                            type="submit"
                            class="flex-1 sm:flex-none relative overflow-hidden group bg-gradient-to-r from-red-500 to-red-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 hover:from-red-600 hover:to-red-700 hover:scale-105 hover:shadow-xl active:scale-95"
                        >
                            <span class="relative z-10 flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <span>{{ __('Supprimer le compte') }}</span>
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-red-600 to-red-700 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Styles additionnels -->
<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
    }
    
    .glass-effect {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
    
    .glass-input {
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
    }
    
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slide-up {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes scale-in {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .animate-fade-in {
        animation: fade-in 0.6s ease-out;
    }
    
    .animate-slide-up {
        animation: slide-up 0.6s ease-out both;
    }
    
    .animate-scale-in {
        animation: scale-in 0.4s ease-out;
    }
</style>