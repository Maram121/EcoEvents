<x-guest-layout>
    <x-glass-card>
        <!-- Logo et titre -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-gradient-to-r from-logo-green to-logo-teal rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12,1L3,5V11C3,16.55 6.84,21.74 12,23C17.16,21.74 21,16.55 21,11V5L12,1M12,7C13.4,7 14.8,8.6 14.8,10V11.5C15.4,11.5 16,12.1 16,12.7V16.5C16,17.1 15.4,17.7 14.8,17.7H9.2C8.6,17.7 8,17.1 8,16.5V12.6C8,12 8.6,11.4 9.2,11.4V10C9.2,8.6 10.6,7 12,7M12,8.2C11.2,8.2 10.5,8.7 10.5,9.5V11.5H13.5V9.5C13.5,8.7 12.8,8.2 12,8.2Z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                {{ __('Mot de passe oublié') }}
            </h1>
            <p class="text-logo-forest/70 mt-2">Réinitialisez votre mot de passe en quelques clics</p>
        </div>

        <!-- Message d'information -->
        <div class="glass-effect rounded-xl p-4 mb-6 border border-logo-teal/30">
            <p class="text-sm text-logo-forest/80 text-center">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input 
                    id="email" 
                    class="block mt-1 w-full" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required 
                    autofocus 
                    placeholder="votre email"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between mt-6">
                <a class="text-sm text-logo-teal hover:text-logo-dark-teal transition-colors duration-300 underline" href="{{ route('login') }}">
                    ← {{ __('Retour à la connexion') }}
                </a>
                
                <x-primary-button class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    {{ __('Envoyer le lien de réinitialisation') }}
                </x-primary-button>
            </div>
        </form>

        <!-- Information supplémentaire -->
        <div class="mt-8 text-center pt-6 border-t border-logo-forest/20">
            <p class="text-logo-forest/70 text-sm">
                {{ __('Vous ne recevez pas l\'email?') }}
                <a href="{{ route('password.request') }}" class="text-logo-teal font-semibold hover:text-logo-dark-teal transition-colors duration-300 underline">
                    {{ __('Renvoyer') }}
                </a>
            </p>
        </div>
    </x-glass-card>
</x-guest-layout>