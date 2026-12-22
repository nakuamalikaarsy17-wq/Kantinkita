<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-orange-600">Menu kampus, tanpa antre</p>
                <h2 class="mt-1 text-2xl font-extrabold leading-tight text-slate-900">{{ __('Katalog KantinKita') }}</h2>
                @if ($selectedCanteen)
                    <p class="mt-1 text-sm text-slate-500">Menampilkan menu dari {{ $selectedCanteen->nama_kantin }}</p>
                @endif
            </div>
            <a href="{{ route('mahasiswa.cart.index') }}" class="inline-flex w-fit items-center gap-2 rounded-xl bg-orange-500 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-orange-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 1.9-1.4L21 9H6"></path><circle cx="10" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle>
                </svg>
                <span>Keranjang</span>
                <span class="rounded-full bg-white/20 px-2 py-0.5 text-xs">{{ count(session('cart', [])) }}</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <section class="relative isolate overflow-hidden rounded-3xl bg-slate-900 px-6 py-8 text-white shadow-xl shadow-slate-200 sm:px-10 sm:py-10">
                <div class="pointer-events-none absolute -right-10 -top-20 h-64 w-64 rounded-full border-[34px] border-orange-500/20"></div>
                <div class="relative flex flex-col justify-between gap-7 md:flex-row md:items-end">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-orange-200">
                            <span class="h-2 w-2 rounded-full bg-orange-400"></span> Pilihan kantin hari ini
                        </span>
                        <h1 class="mt-4 text-3xl font-extrabold leading-tight sm:text-4xl">Isi jeda kelas dengan yang kamu suka.</h1>
                        <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300 sm:text-base">Pilih menu, pesan lebih awal, lalu kami antar ke lokasi kampus pilihanmu.</p>
                    </div>
                    <div class="flex gap-3 text-4xl" aria-hidden="true"><span>🍛</span><span>🥤</span><span>🍩</span></div>
                </div>
            </section>

            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('error') }}</div>
            @endif

            <section>
                <div class="mb-3 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-orange-600">Temukan favoritmu</p>
                        <h2 class="mt-1 text-xl font-bold text-slate-900">Pilih toko kantin</h2>
                    </div>
                </div>
                <div class="flex gap-2 overflow-x-auto pb-2">
                    <a href="{{ route('mahasiswa.katalog.index', array_filter(['kategori' => $kategori])) }}" class="shrink-0 rounded-full border px-4 py-2 text-sm font-semibold transition {{ !$canteenId ? 'border-orange-500 bg-orange-500 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-orange-300 hover:text-orange-600' }}">
                        Semua Toko
                    </a>
                    @foreach ($canteens as $canteen)
                        <a href="{{ route('mahasiswa.katalog.index', array_filter(['kategori' => $kategori, 'kantin' => $canteen->id])) }}" class="shrink-0 rounded-full border px-4 py-2 text-sm font-semibold transition {{ $canteenId == $canteen->id ? 'border-orange-500 bg-orange-500 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-orange-300 hover:text-orange-600' }}">
                            {{ $canteen->nama_kantin }} <span class="ml-1 opacity-70">({{ $canteen->menu_tersedia_count }})</span>
                        </a>
                    @endforeach
                </div>
            </section>

            <section>
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-orange-600">Pilih sesuai selera</p>
                        <h2 class="mt-1 text-xl font-bold text-slate-900">Menu tersedia</h2>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('mahasiswa.katalog.index', array_filter(['kantin' => $canteenId])) }}" class="rounded-full px-4 py-2 text-sm font-semibold {{ !$kategori ? 'bg-orange-500 text-white' : 'border border-slate-200 bg-white text-slate-600 hover:border-orange-300' }}">Semua</a>
                        <a href="{{ route('mahasiswa.katalog.index', array_filter(['kategori' => 'Makanan', 'kantin' => $canteenId])) }}" class="rounded-full px-4 py-2 text-sm font-semibold {{ $kategori == 'Makanan' ? 'bg-orange-500 text-white' : 'border border-slate-200 bg-white text-slate-600 hover:border-orange-300' }}">Makanan</a>
                        <a href="{{ route('mahasiswa.katalog.index', array_filter(['kategori' => 'Minuman', 'kantin' => $canteenId])) }}" class="rounded-full px-4 py-2 text-sm font-semibold {{ $kategori == 'Minuman' ? 'bg-orange-500 text-white' : 'border border-slate-200 bg-white text-slate-600 hover:border-orange-300' }}">Minuman</a>
                        <a href="{{ route('mahasiswa.katalog.index', array_filter(['kategori' => 'Camilan', 'kantin' => $canteenId])) }}" class="rounded-full px-4 py-2 text-sm font-semibold {{ $kategori == 'Camilan' ? 'bg-orange-500 text-white' : 'border border-slate-200 bg-white text-slate-600 hover:border-orange-300' }}">Camilan</a>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($menus as $menu)
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:border-orange-200 hover:shadow-lg hover:shadow-orange-100/70">
                            @if ($menu->foto)
                                <img src="{{ asset('storage/' . $menu->foto) }}" alt="{{ $menu->nama_menu }}" class="h-52 w-full object-cover transition duration-300 group-hover:scale-[1.02]">
                            @else
                                <div class="flex h-52 items-center justify-center bg-gradient-to-br from-orange-50 to-amber-100 text-6xl" aria-label="Ilustrasi menu tanpa foto">🍽️</div>
                            @endif
                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700">{{ $menu->canteen?->nama_kantin ?? 'Toko tidak tersedia' }}</span>
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ $menu->kategori }}</span>
                                </div>
                                <h3 class="mt-3 text-lg font-bold text-slate-900">{{ $menu->nama_menu }}</h3>
                                <p class="mt-1 flex-1 text-sm leading-6 text-slate-500">{{ Str::limit($menu->deskripsi, 70) }}</p>
                                <div class="mt-4 flex items-end justify-between gap-3 border-t border-slate-100 pt-4">
                                    <div>
                                        <span class="block text-xs text-slate-400">Harga</span>
                                        <span class="text-lg font-extrabold text-orange-600">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                    </div>
                                    <span class="text-xs font-medium text-slate-500">Stok: {{ $menu->stok }}</span>
                                </div>
                            </div>
                            <div class="px-5 pb-5">
                                <form action="{{ route('mahasiswa.cart.add', $menu->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full rounded-xl bg-orange-500 px-4 py-3 text-sm font-bold text-white transition hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                                        + Tambah ke Keranjang
                                    </button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                            <span class="text-4xl" aria-hidden="true">🥣</span>
                            <p class="mt-3 font-semibold text-slate-700">Belum ada menu yang tersedia.</p>
                            <p class="mt-1 text-sm">Coba pilih toko atau kategori lainnya.</p>
                        </div>
                    @endforelse
                </div>
                <div class="mt-7">{{ $menus->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>
