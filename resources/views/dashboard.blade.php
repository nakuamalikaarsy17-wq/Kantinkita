@php
    $user = auth()->user();
    $role = $user->role;

    if ($role === 'admin') {
        $roleLabel = 'Admin Kantin';
        $welcomeText = 'Kantin rapi, pelayanan makin berarti.';
        $welcomeDescription = 'Kelola menu dan pantau pesanan masuk dengan lebih mudah.';
        $primaryLabel = 'Kelola Menu';
        $primaryUrl = route('admin.menus.index');
        $shortcuts = [
            [
                'number' => '01',
                'title' => 'Kelola Menu',
                'description' => 'Atur pilihan makanan, harga, stok, dan foto menu.',
                'url' => route('admin.menus.index'),
                'icon' => 'menu',
                'tone' => 'bg-orange-100 text-orange-700',
            ],
            [
                'number' => '02',
                'title' => 'Pesanan Masuk',
                'description' => 'Lihat pesanan mahasiswa dan atur estimasi tiba.',
                'url' => route('admin.orders.index'),
                'icon' => 'orders',
                'tone' => 'bg-orange-100 text-orange-800',
            ],
            [
                'number' => '03',
                'title' => 'Kelola Toko Kantin',
                'description' => 'Tambah toko baru seperti Eko Kantin dan atur lokasinya.',
                'url' => route('admin.canteens.index'),
                'icon' => 'store',
                'tone' => 'bg-orange-100 text-orange-800',
            ],
        ];
    } elseif ($role === 'petugas') {
        $roleLabel = 'Petugas Pengantar';
        $welcomeText = 'Antarkan pesanan, hadirkan senyuman.';
        $welcomeDescription = 'Semua pesanan yang perlu diantar bisa kamu pantau dari satu tempat.';
        $primaryLabel = 'Lihat Antrean';
        $primaryUrl = route('petugas.orders.index');
        $shortcuts = [
            [
                'number' => '01',
                'title' => 'Antrean Pengantaran',
                'description' => 'Periksa pesanan yang siap diantar dan perbarui statusnya.',
                'url' => route('petugas.orders.index'),
                'icon' => 'delivery',
                'tone' => 'bg-orange-100 text-orange-800',
            ],
            [
                'number' => '02',
                'title' => 'Profil Saya',
                'description' => 'Pastikan informasi akun dan kontak tetap terbaru.',
                'url' => route('profile.edit'),
                'icon' => 'profile',
                'tone' => 'bg-orange-100 text-orange-800',
            ],
        ];
    } elseif ($role === 'mahasiswa') {
        $roleLabel = 'Mahasiswa';
        $welcomeText = 'Lagi lapar? Temukan favoritmu.';
        $welcomeDescription = 'Jelajahi menu kantin, simpan pilihan di keranjang, lalu pesan dengan praktis.';
        $primaryLabel = 'Jelajahi Katalog';
        $primaryUrl = route('mahasiswa.katalog.index');
        $shortcuts = [
            [
                'number' => '01',
                'title' => 'Katalog Menu',
                'description' => 'Temukan makanan, minuman, dan camilan favorit.',
                'url' => route('mahasiswa.katalog.index'),
                'icon' => 'menu',
                'tone' => 'bg-orange-100 text-orange-700',
            ],
            [
                'number' => '02',
                'title' => 'Keranjang',
                'description' => 'Periksa pilihanmu sebelum membuat pesanan.',
                'url' => route('mahasiswa.cart.index'),
                'icon' => 'cart',
                'tone' => 'bg-orange-100 text-orange-800',
            ],
            [
                'number' => '03',
                'title' => 'Pesanan Saya',
                'description' => 'Pantau status pesanan yang sedang diproses.',
                'url' => route('mahasiswa.pesanan.index'),
                'icon' => 'orders',
                'tone' => 'bg-orange-100 text-orange-800',
            ],
        ];
    } else {
        $roleLabel = 'Pengguna';
        $welcomeText = 'Selamat datang di KantinKita.';
        $welcomeDescription = 'Kelola informasi akunmu dan nikmati kemudahan layanan kantin.';
        $primaryLabel = 'Lihat Profil';
        $primaryUrl = route('profile.edit');
        $shortcuts = [
            [
                'number' => '01',
                'title' => 'Profil Saya',
                'description' => 'Lihat dan perbarui informasi akun.',
                'url' => route('profile.edit'),
                'icon' => 'profile',
                'tone' => 'bg-orange-100 text-orange-800',
            ],
        ];
    }
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-orange-700">Ruang Kantin Digital</p>
                <h2 class="mt-1 text-2xl font-bold leading-tight text-gray-900">{{ __('Dashboard') }}</h2>
            </div>
            <div class="inline-flex w-fit items-center gap-2 rounded-full bg-orange-50 px-4 py-2 text-sm font-medium text-orange-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="3.5" y="5" width="17" height="15.5" rx="2"></rect>
                    <path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17"></path>
                </svg>
                {{ now()->format('d/m/Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <section class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-orange-800 via-orange-700 to-orange-600 px-6 py-8 shadow-xl shadow-orange-200 sm:px-10 sm:py-11">
                <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full border-[36px] border-white/10"></div>
                <div class="pointer-events-none absolute bottom-[-5rem] right-1/3 h-44 w-44 rounded-full bg-fuchsia-400/20 blur-2xl"></div>

                <div class="relative grid items-center gap-8 md:grid-cols-[1fr_auto]">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-orange-50">
                            <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                            {{ $roleLabel }}
                        </div>
                        <p class="mt-5 text-sm font-medium text-orange-100">Halo, {{ $user->name }} 👋</p>
                        <h1 class="mt-2 text-3xl font-extrabold leading-tight text-white sm:text-4xl">{{ $welcomeText }}</h1>
                        <p class="mt-3 max-w-xl text-sm leading-6 text-orange-100 sm:text-base">{{ $welcomeDescription }}</p>
                        <a href="{{ $primaryUrl }}" class="mt-7 inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-orange-700 shadow-lg transition hover:-translate-y-0.5 hover:bg-orange-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-orange-600">
                            {{ $primaryLabel }}
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </a>
                    </div>

                    <div class="relative hidden h-52 w-60 items-center justify-center md:flex" aria-hidden="true">
                        <div class="absolute h-48 w-48 rounded-full bg-white/10"></div>
                        <div class="absolute right-2 top-5 w-48 rotate-3 rounded-2xl bg-white p-4 shadow-2xl">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-gray-500">KantinKita</span>
                                <span class="rounded-full bg-emerald-100 px-2 py-1 text-[10px] font-bold text-emerald-700">SIAP</span>
                            </div>
                            <div class="mt-5 flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-100 text-2xl">🍜</div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Menu favorit</p>
                                    <p class="mt-1 text-xs text-gray-500">Selalu dekat, selalu lezat</p>
                                </div>
                            </div>
                            <div class="mt-4 h-2 rounded-full bg-gray-100">
                                <div class="h-2 w-3/4 rounded-full bg-gradient-to-r from-orange-700 to-orange-500"></div>
                            </div>
                        </div>
                        <div class="absolute bottom-3 left-0 rounded-xl border border-white/60 bg-white/95 px-3 py-2 text-xs font-bold text-orange-700 shadow-lg">
                            Praktis untuk semua
                        </div>
                    </div>
                </div>
            </section>

            <section>
                <div class="mb-5 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-orange-700">Mulai dari sini</p>
                        <h2 class="mt-1 text-xl font-bold text-gray-900">Akses cepat</h2>
                    </div>
                    <p class="hidden text-sm text-gray-500 sm:block">Pilih layanan yang kamu butuhkan</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 {{ count($shortcuts) > 2 ? 'lg:grid-cols-3' : '' }}">
                    @foreach ($shortcuts as $shortcut)
                        <a href="{{ $shortcut['url'] }}" class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-orange-100 hover:shadow-lg hover:shadow-orange-100/70 focus:outline-none focus:ring-2 focus:ring-orange-700 focus:ring-offset-2">
                            <div class="flex items-start justify-between">
                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $shortcut['tone'] }}">
                                    @if ($shortcut['icon'] === 'menu')
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path d="M4 6.5h16M4 12h16M4 17.5h10"></path>
                                            <circle cx="18" cy="17.5" r="2"></circle>
                                        </svg>
                                    @elseif ($shortcut['icon'] === 'orders')
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path d="M7 3.5h8l4 4v13H7a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2Z"></path>
                                            <path d="M14.5 3.5v4h4M9 12h6M9 16h6"></path>
                                        </svg>
                                    @elseif ($shortcut['icon'] === 'cart')
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path d="M3.5 4h2l2.2 11.1a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 1.9-1.4L21 9H6.1"></path>
                                            <circle cx="10" cy="20" r="1.2"></circle>
                                            <circle cx="18" cy="20" r="1.2"></circle>
                                        </svg>
                                    @elseif ($shortcut['icon'] === 'delivery')
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <circle cx="6" cy="17.5" r="2.5"></circle>
                                            <circle cx="18" cy="17.5" r="2.5"></circle>
                                            <path d="M8.5 17.5h5l-3.5-7H6.5M13.5 17.5l3-5h3.2l1.5 3M13 8.5h3"></path>
                                        </svg>
                                    @elseif ($shortcut['icon'] === 'store')
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path d="M4 10v10h16V10M3 9l2-5h14l2 5"></path>
                                            <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0M9 20v-6h6v6"></path>
                                        </svg>
                                    @else
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <circle cx="12" cy="8" r="3.5"></circle>
                                            <path d="M5 20a7 7 0 0 1 14 0"></path>
                                        </svg>
                                    @endif
                                </div>
                                <span class="text-xs font-bold tracking-widest text-gray-300">{{ $shortcut['number'] }}</span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-gray-900 group-hover:text-orange-700">{{ $shortcut['title'] }}</h3>
                            <p class="mt-2 min-h-12 text-sm leading-6 text-gray-500">{{ $shortcut['description'] }}</p>
                            <span class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-orange-700">
                                Buka layanan
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
