@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-logo-forest mb-2']) }}>
    {{ $slot }}
</label>