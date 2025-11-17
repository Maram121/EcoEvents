<section class="animate-fade-in">
    <header class="glass-card rounded-2xl p-6 mb-6 border border-white/20 backdrop-blur-xl">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-logo-forest to-logo-green flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-2xl font-bold bg-gradient-to-r from-logo-forest to-logo-green bg-clip-text text-transparent">
                    {{ __('Mise à jour du mot de passe') }}
                </h2>
                <p class="mt-1 text-sm text-logo-forest/70">
                    {{ __('Assurez-vous que votre compte utilise un mot de passe long et aléatoire pour rester sécurisé.') }}
                </p>
            </div>
        </div>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-8">
        @csrf
        @method('put')

        <!-- Mot de passe actuel -->
        <div class="group animate-slide-up" style="animation-delay: 100ms">
            <div class="flex items-center justify-between mb-3">
                <label for="update_password_current_password" class="block text-sm font-semibold text-logo-forest transition-all duration-300 group-hover:text-logo-forest">
                    {{ __('Mot de passe actuel') }}
                </label>
                <div class="w-2 h-2 rounded-full bg-logo-forest opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>
            <div class="relative">
                <input 
                    id="update_password_current_password" 
                    name="current_password" 
                    type="password" 
                    class="glass-input w-full px-4 py-4 rounded-xl border-2 border-white/20 bg-white/5 backdrop-blur-xl text-logo-forest placeholder-logo-forest/40 transition-all duration-300 focus:border-logo-forest focus:bg-white/10 focus:scale-[1.02] focus:shadow-lg"
                    autocomplete="current-password"
                    placeholder="••••••••"
                />
                <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-logo-forest/10 to-logo-green/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300 -z-10"></div>
            </div>
            @error('current_password', 'updatePassword')
                <div class="flex items-center space-x-2 mt-2 text-red-500 animate-shake">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm">{{ $message }}</span>
                </div>
            @enderror
        </div>

        <!-- Nouveau mot de passe -->
        <div class="group animate-slide-up" style="animation-delay: 200ms">
            <div class="flex items-center justify-between mb-3">
                <label for="update_password_password" class="block text-sm font-semibold text-logo-forest transition-all duration-300 group-hover:text-logo-teal">
                    {{ __('Nouveau mot de passe') }}
                </label>
                <div class="w-2 h-2 rounded-full bg-logo-teal opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>
            <div class="relative">
                <input 
                    id="update_password_password" 
                    name="password" 
                    type="password" 
                    class="glass-input w-full px-4 py-4 rounded-xl border-2 border-white/20 bg-white/5 backdrop-blur-xl text-logo-forest placeholder-logo-forest/40 transition-all duration-300 focus:border-logo-teal focus:bg-white/10 focus:scale-[1.02] focus:shadow-lg"
                    autocomplete="new-password"
                    placeholder="••••••••"
                />
                <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-logo-teal/10 to-logo-dark-teal/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300 -z-10"></div>
            </div>
            @error('password', 'updatePassword')
                <div class="flex items-center space-x-2 mt-2 text-red-500 animate-shake">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm">{{ $message }}</span>
                </div>
            @enderror
        </div>

        <!-- Confirmation du mot de passe -->
        <div class="group animate-slide-up" style="animation-delay: 300ms">
            <div class="flex items-center justify-between mb-3">
                <label for="update_password_password_confirmation" class="block text-sm font-semibold text-logo-forest transition-all duration-300 group-hover:text-logo-green">
                    {{ __('Confirmer le mot de passe') }}
                </label>
                <div class="w-2 h-2 rounded-full bg-logo-green opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>
            <div class="relative">
                <input 
                    id="update_password_password_confirmation" 
                    name="password_confirmation" 
                    type="password" 
                    class="glass-input w-full px-4 py-4 rounded-xl border-2 border-white/20 bg-white/5 backdrop-blur-xl text-logo-forest placeholder-logo-forest/40 transition-all duration-300 focus:border-logo-green focus:bg-white/10 focus:scale-[1.02] focus:shadow-lg"
                    autocomplete="new-password"
                    placeholder="••••••••"
                />
                <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-logo-green/10 to-logo-lime/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300 -z-10"></div>
            </div>
            @error('password_confirmation', 'updatePassword')
                <div class="flex items-center space-x-2 mt-2 text-red-500 animate-shake">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm">{{ $message }}</span>
                </div>
            @enderror
        </div>

        <!-- Indicateur de force du mot de passe (optionnel) -->
        <div class="animate-slide-up" style="animation-delay: 400ms">
            <div class="glass-card rounded-xl p-4 border border-white/20 backdrop-blur-xl">
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-logo-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-logo-forest">Conseils de sécurité</p>
                        <p class="text-xs text-logo-forest/60 mt-1">
                            Utilisez au moins 8 caractères avec des majuscules, minuscules, chiffres et symboles.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bouton de sauvegarde -->
        <div class="animate-slide-up" style="animation-delay: 500ms">
            <div class="flex items-center space-x-4">
                <button 
                    type="submit"
                    class="relative overflow-hidden group bg-gradient-to-r from-logo-forest to-logo-green text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 hover:from-logo-green hover:to-logo-teal hover:scale-105 hover:shadow-2xl active:scale-95"
                >
                    <span class="relative z-10 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                        <span>{{ __('Mettre à jour le mot de passe') }}</span>
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-logo-green to-logo-teal opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </button>

                <!-- Message de succès -->
                @if (session('status') === 'password-updated')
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
                        <span class="text-green-700 font-medium">{{ __('Mot de passe mis à jour !') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </form>
</section>

<!-- Script pour l'indicateur de force du mot de passe (optionnel) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('update_password_password');
    const strengthIndicator = document.createElement('div');
    strengthIndicator.className = 'mt-2';
    
    if (passwordInput) {
        passwordInput.parentNode.appendChild(strengthIndicator);
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            let feedback = '';
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;
            
            const colors = [
                'from-red-500 to-red-600',
                'from-orange-500 to-orange-600', 
                'from-yellow-500 to-yellow-600',
                'from-logo-green to-logo-lime',
                'from-logo-teal to-logo-dark-teal'
            ];
            
            const messages = [
                'Très faible',
                'Faible',
                'Moyen',
                'Fort',
                'Très fort'
            ];
            
            strengthIndicator.innerHTML = `
                <div class="flex items-center space-x-3">
                    <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r ${colors[strength]} transition-all duration-500" style="width: ${(strength / 4) * 100}%"></div>
                    </div>
                    <span class="text-xs font-medium text-logo-forest">${messages[strength]}</span>
                </div>
            `;
        });
    }
});
</script>