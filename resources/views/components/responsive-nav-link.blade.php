@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-orange-500 bg-orange-50 py-2 ps-3 pe-4 text-start text-base font-semibold text-orange-700 transition duration-150 ease-in-out focus:outline-none'
            : 'block w-full border-l-4 border-transparent py-2 ps-3 pe-4 text-start text-base font-medium text-slate-600 transition duration-150 ease-in-out hover:border-orange-300 hover:bg-orange-50 hover:text-orange-700 focus:border-orange-300 focus:bg-orange-50 focus:text-orange-700 focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
