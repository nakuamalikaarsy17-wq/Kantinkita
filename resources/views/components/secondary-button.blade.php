<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center rounded-xl border border-orange-200 bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-widest text-stone-700 shadow-sm transition duration-150 ease-in-out hover:bg-orange-50 focus:outline-none focus:ring-2 focus:ring-orange-700 focus:ring-offset-2 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
