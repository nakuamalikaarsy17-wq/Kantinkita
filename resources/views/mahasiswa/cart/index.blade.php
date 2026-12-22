<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-orange-600">Cek pilihanmu</p>
            <h2 class="mt-1 text-2xl font-extrabold leading-tight text-slate-900">{{ __('Keranjang & Checkout') }}</h2>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-bold">Periksa kembali detail pengantaran.</p>
                    @foreach ($errors->all() as $error)
                        <p class="mt-1">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[1.4fr_.8fr]">
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5 sm:px-7">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-orange-600">Pesanan kamu</p>
                            <h3 class="mt-1 text-lg font-bold text-slate-900">Item dalam keranjang</h3>
                        </div>
                        <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700">{{ count($cart) }} item</span>
                    </div>
                    <div class="p-5 sm:p-7">
                        @if (!empty($cart) && session('cart_canteen_name'))
                            <div class="mb-5 rounded-xl border border-orange-100 bg-orange-50 p-4 text-sm text-orange-800">
                                Toko: <span class="font-bold">{{ session('cart_canteen_name') }}</span>
                                <span class="mt-1 block text-xs text-orange-700">Satu keranjang hanya untuk satu toko kantin.</span>
                            </div>
                        @endif

                        @if (empty($cart))
                            <div class="py-10 text-center">
                                <span class="text-5xl" aria-hidden="true">🛒</span>
                                <p class="mt-4 font-bold text-slate-800">Keranjangmu masih kosong</p>
                                <p class="mt-1 text-sm text-slate-500">Yuk, cari menu untuk menemani jeda kelas.</p>
                                <a href="{{ route('mahasiswa.katalog.index') }}" class="mt-5 inline-flex rounded-xl bg-orange-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-orange-600">Lihat katalog</a>
                            </div>
                        @else
                            <div class="divide-y divide-slate-100">
                                @foreach ($cart as $id => $item)
                                    <article class="flex flex-col gap-4 py-5 first:pt-0 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="flex min-w-0 items-center gap-4">
                                            @if ($item['foto'])
                                                <img src="{{ asset('storage/' . $item['foto']) }}" alt="{{ $item['nama_menu'] }}" class="h-20 w-20 shrink-0 rounded-xl object-cover">
                                            @else
                                                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-3xl" aria-label="Ilustrasi menu tanpa foto">🍽️</div>
                                            @endif
                                            <div class="min-w-0">
                                                <h4 class="truncate font-bold text-slate-900">{{ $item['nama_menu'] }}</h4>
                                                <p class="mt-1 text-sm font-semibold text-orange-600">Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
                                                <p class="mt-1 text-xs text-slate-400">Subtotal Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</p>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between gap-4 sm:justify-end">
                                            <div class="inline-flex items-center rounded-xl border border-slate-200 bg-white p-1">
                                                <form action="{{ route('mahasiswa.cart.update', $id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="jumlah" value="{{ max(1, $item['jumlah'] - 1) }}">
                                                    <button type="submit" aria-label="Kurangi jumlah {{ $item['nama_menu'] }}" class="flex h-9 w-9 items-center justify-center rounded-lg text-lg font-semibold text-slate-600 transition hover:bg-orange-50 hover:text-orange-600">−</button>
                                                </form>
                                                <span class="min-w-9 text-center text-sm font-bold text-slate-800">{{ $item['jumlah'] }}</span>
                                                <form action="{{ route('mahasiswa.cart.update', $id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="jumlah" value="{{ $item['jumlah'] + 1 }}">
                                                    <button type="submit" aria-label="Tambah jumlah {{ $item['nama_menu'] }}" class="flex h-9 w-9 items-center justify-center rounded-lg text-lg font-semibold text-slate-600 transition hover:bg-orange-50 hover:text-orange-600">+</button>
                                                </form>
                                            </div>
                                            <form action="{{ route('mahasiswa.cart.remove', $id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg px-2 py-2 text-sm font-semibold text-slate-400 transition hover:bg-red-50 hover:text-red-600">Hapus</button>
                                            </form>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>

                <aside class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7 lg:sticky lg:top-24">
                    <div class="border-b border-slate-100 pb-4">
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-orange-600">Langkah terakhir</p>
                        <h3 class="mt-1 text-lg font-bold text-slate-900">Detail pengantaran</h3>
                    </div>

                    <form action="{{ route('mahasiswa.cart.checkout') }}" method="POST" class="pt-5">
                        @csrf
                        <div>
                            <label for="lokasi_pengantaran" class="block text-sm font-semibold text-slate-700">Lokasi pengantaran <span class="text-orange-600">*</span></label>
                            <input id="lokasi_pengantaran" type="text" name="lokasi_pengantaran" value="{{ old('lokasi_pengantaran') }}" placeholder="Contoh: Gedung Komputer, R.201" class="mt-2 w-full rounded-xl border-slate-200 text-sm shadow-sm placeholder:text-slate-400 focus:border-orange-500 focus:ring-orange-500" required>
                            <span class="mt-1.5 block text-xs text-slate-400">Tuliskan nama gedung dan nomor ruangan secara lengkap.</span>
                            @error('lokasi_pengantaran')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="mt-5">
                            <label for="catatan" class="block text-sm font-semibold text-slate-700">Catatan pesanan <span class="font-normal text-slate-400">(opsional)</span></label>
                            <textarea id="catatan" name="catatan" placeholder="Contoh: Es batu sedikit, sambal dipisah." class="mt-2 w-full rounded-xl border-slate-200 text-sm shadow-sm placeholder:text-slate-400 focus:border-orange-500 focus:ring-orange-500" rows="3">{{ old('catatan') }}</textarea>
                            @error('catatan')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="mt-5 rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">Kontak pemesan</p>
                            <p class="mt-2 font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="mt-0.5 text-sm text-slate-500">{{ auth()->user()->no_hp ?: auth()->user()->email }}</p>
                        </div>

                        <div class="mt-5 rounded-xl border-2 border-orange-400 bg-orange-50 p-4 ring-2 ring-orange-100">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.12em] text-orange-700">Metode pembayaran</p>
                                    <p class="mt-1 font-bold text-slate-900">Tunai saat diterima</p>
                                    <p class="mt-0.5 text-xs text-slate-500">Bayar langsung kepada petugas (COD).</p>
                                </div>
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-orange-500 text-xs font-bold text-white" aria-label="Dipilih">✓</span>
                            </div>
                        </div>

                        <div class="mt-5 space-y-3 border-t border-slate-100 pt-4 text-sm">
                            <div class="flex justify-between text-slate-600"><span>Subtotal menu</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
                            <div class="flex justify-between text-slate-600"><span>Pengantaran kampus</span><span class="font-semibold text-emerald-600">Tanpa biaya tambahan</span></div>
                            <div class="flex justify-between border-t border-slate-200 pt-3 text-base font-extrabold text-slate-900">
                                <span>Total bayar</span><span class="text-orange-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <button type="submit" class="mt-5 w-full rounded-xl bg-orange-500 px-4 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 {{ empty($cart) ? 'cursor-not-allowed opacity-50' : '' }}" {{ empty($cart) ? 'disabled' : '' }}>
                            Pesan & Antar Makanan
                        </button>
                    </form>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
