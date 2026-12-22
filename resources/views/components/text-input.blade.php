@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'rounded-xl border-slate-200 bg-white shadow-sm focus:border-orange-500 focus:ring-orange-500']) !!}>
