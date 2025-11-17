<nav class="glass-effect sticky top-0 z-50 animate-fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Updated logo to use actual logo image with enhanced effects -->
            <div class="flex items-center space-x-2 animate-scale-in">
                <a href="{{ route('dashboard') }}" class="flex items-center group">
                   <div class="h-16 w-16 rounded-full flex items-center justify-center animate-pulse-glow group-hover:scale-110 transition-transform duration-300 overflow-hidden">
                       <img src="/images/logo.png" alt="EcoEvents Logo" class="h-14 w-14 object-contain">
                   </div>
                    <!-- Updated text gradient to match logo colors -->
                    <span class="ml-2 text-xl font-bold bg-gradient-to-r from-logo-forest to-logo-teal bg-clip-text text-transparent">EcoEvents</span>
                </a>
            </div>

            <!-- Updated navigation links with logo colors -->
            <div class="hidden md:flex space-x-2 animate-slide-up">
                <a href="{{ route('dashboard') }}" class="text-logo-forest hover:bg-logo-green/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-green">Tableau de bord</a>
                <a href="#" class="text-logo-forest hover:bg-logo-green/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-green">Événements</a>
                <a href="#" class="text-logo-forest hover:bg-logo-teal/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-teal">Articles</a>
                <a href="#" class="text-logo-forest hover:bg-logo-green/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-green">Partenaires</a>
                <a href="#" class="text-logo-forest hover:bg-logo-teal/20 hover:backdrop-blur-sm px-4 py-2 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-lg hover:text-logo-teal">Contact</a>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="glass-effect inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-full text-logo-forest hover:bg-white/20 focus:outline-none transition ease-in-out duration-300 hover:scale-105">
<div>
    @auth
        {{ Auth::user()->name }}
    @else
        Guest
    @endauth
</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="md:hidden">
                <!-- Updated mobile button color -->
                <button class="text-logo-forest focus:outline-none glass-effect p-2 rounded-lg hover:bg-white/20 transition-all duration-300">☰</button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
@auth
    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
@else
    <div class="font-medium text-base text-gray-800">Guest</div>
    <div class="font-medium text-sm text-gray-500">guest@example.com</div>
@endauth

            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
