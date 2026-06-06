@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-white/60 mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>
