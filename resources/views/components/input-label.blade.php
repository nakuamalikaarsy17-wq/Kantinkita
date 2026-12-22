@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-[#44403C]']) }}>
    {{ $value ?? $slot }}
</label>
