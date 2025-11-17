<section class="animate-fade-in">
    <header class="glass-card rounded-2xl p-6 mb-6 border border-white/20 backdrop-blur-xl">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-logo-green to-logo-teal flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-2xl font-bold bg-gradient-to-r from-logo-forest to-logo-teal bg-clip-text text-transparent">
                    {{ __('Informations du Profil') }}
                </h2>
                <p class="mt-1 text-sm text-logo-forest/70">
                    {{ __("Mettez à jour les informations de votre compte et votre adresse email.") }}
                </p>
            </div>
        </div>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-8">
        @csrf
        @method('patch')

        <!-- Champ Nom -->
        <div class="group animate-slide-up" style="animation-delay: 100ms">
            <div class="flex items-center justify-between mb-3">
                <label for="name" class="block text-sm font-semibold text-logo-forest transition-all duration-300 group-hover:text-logo-green">
                    {{ __('Nom') }}
                </label>
                <div class="w-2 h-2 rounded-full bg-logo-green opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>
            <div class="relative">
                <input 
                    id="name" 
                    name="name" 
                    type="text" 
                    class="glass-input w-full px-4 py-4 rounded-xl border-2 border-white/20 bg-white/5 backdrop-blur-xl text-logo-forest placeholder-logo-forest/40 transition-all duration-300 focus:border-logo-green focus:bg-white/10 focus:scale-[1.02] focus:shadow-lg"
                    value="{{ old('name', $user->name) }}" 
                    required 
                    autofocus 
                    autocomplete="name"
                    placeholder="Votre nom complet"
                />
                <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-logo-green/10 to-logo-teal/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300 -z-10"></div>
            </div>
            @error('name')
                <div class="flex items-center space-x-2 mt-2 text-red-500 animate-shake">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm">{{ $message }}</span>
                </div>
            @enderror
        </div>

        <!-- Champ Email -->
        <div class="group animate-slide-up" style="animation-delay: 200ms">
            <div class="flex items-center justify-between mb-3">
                <label for="email" class="block text-sm font-semibold text-logo-forest transition-all duration-300 group-hover:text-logo-teal">
                    {{ __('Email') }}
                </label>
                <div class="w-2 h-2 rounded-full bg-logo-teal opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>
            <div class="relative">
                <input 
                    id="email" 
                    name="email" 
                    type="email" 
                    class="glass-input w-full px-4 py-4 rounded-xl border-2 border-white/20 bg-white/5 backdrop-blur-xl text-logo-forest placeholder-logo-forest/40 transition-all duration-300 focus:border-logo-teal focus:bg-white/10 focus:scale-[1.02] focus:shadow-lg"
                    value="{{ old('email', $user->email) }}" 
                    required 
                    autocomplete="username"
                    placeholder="votre@email.com"
                />
                <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-logo-teal/10 to-logo-dark-teal/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300 -z-10"></div>
            </div>
            @error('email')
                <div class="flex items-center space-x-2 mt-2 text-red-500 animate-shake">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm">{{ $message }}</span>
                </div>
            @enderror

            <!-- Vérification d'email -->
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 p-4 rounded-xl bg-amber-500/10 border border-amber-500/20 backdrop-blur-xl animate-pulse">
                    <div class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-amber-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-amber-700">
                                {{ __('Votre adresse email n\'est pas vérifiée.') }}
                            </p>
                            <button 
                                form="send-verification" 
                                class="mt-2 text-sm text-amber-600 hover:text-amber-700 font-medium transition-all duration-300 hover:scale-105 inline-flex items-center space-x-1"
                            >
                                <span>{{ __('Renvoyer l\'email de vérification') }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <div class="mt-3 p-3 rounded-lg bg-green-500/10 border border-green-500/20 animate-scale-in">
                            <div class="flex items-center space-x-2 text-green-600">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm font-medium">{{ __('Un nouveau lien de vérification a été envoyé à votre adresse email.') }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Bouton de sauvegarde -->
        <div class="animate-slide-up" style="animation-delay: 300ms">
            <div class="flex items-center space-x-4">
                <button 
                    type="submit"
                    class="relative overflow-hidden group bg-gradient-to-r from-logo-green to-logo-teal text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 hover:from-logo-lime hover:to-logo-dark-teal hover:scale-105 hover:shadow-2xl active:scale-95"
                >
                    <span class="relative z-10 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>{{ __('Enregistrer les modifications') }}</span>
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-logo-lime to-logo-green opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </button>

                <!-- Message de succès -->
                @if (session('status') === 'profile-updated')
                    <div
                        x-data="{
                            show: true,
                            init() {
                                setTimeout(() => this.show = false, 3000)
                            }
                        }"
                        x-show="show"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-95"
                        class="flex items-center space-x-2 px-4 py-3 rounded-xl bg-green-500/10 border border-green-500/20 backdrop-blur-xl"
                    >
                        <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <span class="text-green-700 font-medium">{{ __('Modifications enregistrées !') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </form>
</section>

<!-- Styles additionnels pour les animations -->
<style>
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    
    .animate-shake {
        animation: shake 0.5s ease-in-out;
    }
    
    .glass-input {
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
    }
    
    .glass-input:focus {
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1), 0 10px 30px -10px rgba(0, 0, 0, 0.1);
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