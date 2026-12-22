<nav x-data="{ open: false }" class="sticky top-0 z-30 border-b border-slate-200 bg-white">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-extrabold tracking-tight text-orange-600">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-500 text-sm font-bold text-white shadow-sm shadow-orange-200">K</span>
                        <span class="text-lg">KantinKita</span>
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    {{-- Menu Khusus Admin Kantin --}}
                    @if (Auth::user()->role === 'admin')
                        <x-nav-link :href="route('admin.menus.index')" :active="request()->routeIs('admin.menus.*')">
                            {{ __('Kelola Menu') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.canteens.index')" :active="request()->routeIs('admin.canteens.*')">
                            {{ __('Kelola Toko') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                            {{ __('Pesanan Masuk') }}
                        </x-nav-link>
                    @endif

                    {{-- Menu Khusus Petugas Pengantar --}}
                    @if (Auth::user()->role === 'petugas')
                        <x-nav-link :href="route('petugas.orders.index')" :active="request()->routeIs('petugas.orders.*')">
                            {{ __('Antrean Pengantaran') }}
                        </x-nav-link>
                    @endif

                    {{-- Menu Khusus Mahasiswa / Pembeli --}}
                    @if (Auth::user()->role === 'mahasiswa')
                        <x-nav-link :href="route('mahasiswa.katalog.index')" :active="request()->routeIs('mahasiswa.katalog.*')">
                            {{ __('Katalog Menu') }}
                        </x-nav-link>
                        <x-nav-link :href="route('mahasiswa.cart.index')" :active="request()->routeIs('mahasiswa.cart.*')">
                            {{ __('Keranjang') }}
                            @if (count(session('cart', [])) > 0)
                                <span class="ml-1.5 rounded-full bg-orange-500 px-2 py-0.5 font-mono text-[11px] font-bold tabular-nums text-white">
                                    {{ count(session('cart', [])) }}
                                </span>
                            @endif
                        </x-nav-link>
                        <x-nav-link :href="route('mahasiswa.pesanan.index')" :active="request()->routeIs('mahasiswa.pesanan.*')">
                            {{ __('Pesanan Saya') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center rounded-xl border border-slate-200 px-3 py-2 text-sm leading-4 font-medium text-slate-700 transition hover:border-orange-300 hover:text-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <div class="flex flex-col text-left">
                                    <span class="font-bold text-slate-900">{{ Auth::user()->name }}</span>
                                    <span class="text-xs font-semibold uppercase tracking-wide text-orange-600">{{ Auth::user()->role }}</span>
                            </div>

                            <div class="ml-2">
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

            <!-- Hamburger Button (Mobile) -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-xl border border-transparent p-2 text-slate-700 transition hover:border-slate-200 hover:text-orange-600 focus:border-orange-500 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            {{-- Mobile Menu Admin --}}
            @if (Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.menus.index')" :active="request()->routeIs('admin.menus.*')">
                    {{ __('Kelola Menu') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.canteens.index')" :active="request()->routeIs('admin.canteens.*')">
                    {{ __('Kelola Toko') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                    {{ __('Pesanan Masuk') }}
                </x-responsive-nav-link>
            @endif

            {{-- Mobile Menu Petugas --}}
            @if (Auth::user()->role === 'petugas')
                <x-responsive-nav-link :href="route('petugas.orders.index')" :active="request()->routeIs('petugas.orders.*')">
                    {{ __('Antrean Pengantaran') }}
                </x-responsive-nav-link>
            @endif

            {{-- Mobile Menu Mahasiswa --}}
            @if (Auth::user()->role === 'mahasiswa')
                <x-responsive-nav-link :href="route('mahasiswa.katalog.index')" :active="request()->routeIs('mahasiswa.katalog.*')">
                    {{ __('Katalog Menu') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mahasiswa.cart.index')" :active="request()->routeIs('mahasiswa.cart.*')">
                    {{ __('Keranjang') }} ({{ count(session('cart', [])) }})
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mahasiswa.pesanan.index')" :active="request()->routeIs('mahasiswa.pesanan.*')">
                    {{ __('Pesanan Saya') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="border-t border-slate-200 bg-slate-50 pt-4 pb-1">
            <div class="px-4">
                <div class="text-base font-semibold text-slate-900">{{ Auth::user()->name }}</div>
                <div class="text-sm font-medium text-slate-500">{{ Auth::user()->email }} · {{ strtoupper(Auth::user()->role) }}</div>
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