<x-guest-layout>
    <x-glass-card>
        <!-- Logo et titre -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-gradient-to-r from-logo-green to-logo-teal rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-logo-green to-logo-teal bg-clip-text text-transparent">
                {{ __('Login') }}
            </h1>
            <p class="text-logo-forest/70 mt-2">Connectez-vous à votre compte EcoEvents</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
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
                    autocomplete="username"
                    placeholder="username@email.com"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input 
                    id="password" 
                    class="block mt-1 w-full"
                    type="password"
                    name="password"
                    required 
                    autocomplete="current-password"
                    placeholder="Votre mot de passe"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-logo-forest/30 text-logo-green focus:ring-logo-green" name="remember">
                    <span class="ms-2 text-sm text-logo-forest/80">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-between mt-4">
                @if (Route::has('password.request'))
                    <a class="text-sm text-logo-teal hover:text-logo-dark-teal transition-colors duration-300 underline" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-primary-button class="ms-3">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>

        <!-- Register Link -->
        <div class="mt-8 text-center pt-6 border-t border-logo-forest/20">
            <p class="text-logo-forest/70 text-sm">
                {{ __('Don\'t have an account?') }}
                <a href="{{ route('register') }}" class="text-logo-teal font-semibold hover:text-logo-dark-teal transition-colors duration-300 underline">
                    {{ __('Register') }}
                </a>
            </p>
        </div>
    </x-glass-card>
</x-guest-layout>