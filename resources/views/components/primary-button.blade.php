<button {{ $attributes->merge(['type' => 'submit', 'class' => 'bg-gradient-to-r from-logo-green to-logo-teal text-white font-semibold py-3 px-6 rounded-xl hover:scale-105 hover:shadow-lg hover:shadow-logo-teal/40 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-logo-green/50 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>