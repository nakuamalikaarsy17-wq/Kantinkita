@php
    $catalogAccess = auth()->check()
        ? (auth()->user()->role === 'mahasiswa' ? 'catalog' : 'dashboard')
        : 'login';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>KantinKita — Portal kantin kampus</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white font-sans text-slate-900 antialiased">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-4 sm:px-8 lg:px-10">
                <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-3" aria-label="KantinKita beranda">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500 text-sm font-bold text-white shadow-sm shadow-orange-200">K</span>
                    <span class="text-lg font-extrabold tracking-tight text-slate-900">Kantin<span class="text-orange-600">Kita</span></span>
                </a>
                <nav class="flex items-center gap-3 text-sm font-semibold sm:gap-6" aria-label="Navigasi akun">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="hidden text-slate-600 transition hover:text-orange-600 sm:inline">Dashboard</a>
                        @if (auth()->user()->role === 'mahasiswa')
                            <a href="{{ route('mahasiswa.katalog.index') }}" class="hidden text-slate-600 transition hover:text-orange-600 sm:inline">Katalog</a>
                            <a href="{{ route('mahasiswa.cart.index') }}" class="relative inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-slate-700 transition hover:border-orange-300 hover:text-orange-600" aria-label="Buka keranjang">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 1.9-1.4L21 9H6"></path><circle cx="10" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle>
                                </svg>
                                <span class="hidden sm:inline">Keranjang</span>
                                @if (count(session('cart', [])) > 0)
                                    <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-orange-500 px-1 text-[10px] font-bold text-white">{{ count(session('cart', [])) }}</span>
                                @endif
                            </a>
                        @endif
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="text-slate-600 transition hover:text-orange-600">Masuk</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-xl bg-orange-500 px-4 py-2.5 text-white shadow-sm transition hover:bg-orange-600">Daftar</a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <section class="grid gap-8 py-8 sm:py-12 lg:grid-cols-[1.05fr_.95fr] lg:items-stretch lg:gap-10 lg:py-14">
                <div class="flex min-h-[26rem] flex-col items-start justify-between rounded-3xl bg-slate-950 p-7 text-white shadow-xl shadow-slate-200 sm:p-10">
                    <p class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-orange-300">
                        <span class="h-2 w-2 rounded-full bg-orange-400"></span> Kantin kampus · pre-order & antar
                    </p>
                    <div class="my-10 max-w-xl">
                        <h1 class="text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-[3.6rem]">Jeda kelas singkat. Pesan makan, bukan antre.</h1>
                        <p class="mt-5 max-w-lg text-sm leading-6 text-slate-300 sm:text-base">Cari makanan dan minuman dari kantin kampus, pesan lebih awal, lalu tentukan lokasi pengantaranmu.</p>
                        <div class="mt-5 flex flex-wrap gap-2 text-xs font-semibold text-slate-300">
                            <span class="rounded-full bg-white/10 px-3 py-1.5">Menu kantin terpusat</span>
                            <span class="rounded-full bg-white/10 px-3 py-1.5">Antar ke lokasi kampus</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-3 rounded-xl bg-orange-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-orange-600">
                                Buka dashboard <span aria-hidden="true">→</span>
                            </a>
                            @if (auth()->user()->role === 'mahasiswa')
                                <a href="{{ route('mahasiswa.katalog.index') }}" class="text-sm font-semibold text-slate-200 underline decoration-orange-400 underline-offset-4 hover:text-white">Jelajahi katalog</a>
                            @endif
                        @else
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center gap-3 rounded-xl bg-orange-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-orange-600">
                                    Mulai pesan <span aria-hidden="true">→</span>
                                </a>
                            @endif
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-200 underline decoration-orange-400 underline-offset-4 hover:text-white">Masuk</a>
                            @endif
                        @endauth
                    </div>
                </div>

                <aside class="relative isolate flex min-h-[26rem] flex-col justify-between overflow-hidden rounded-3xl bg-gradient-to-br from-orange-50 via-amber-50 to-white p-6 sm:p-8" aria-label="Ilustrasi pengalaman KantinKita">
                    <div class="pointer-events-none absolute -right-10 -top-10 h-64 w-64 rounded-full border-[34px] border-orange-200/60"></div>
                    <div class="relative flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-orange-700">Waktu makan jadi mudah</p>
                            <h2 class="mt-1 text-xl font-extrabold text-slate-900">Kantin favoritmu, dekat.</h2>
                        </div>
                        <span class="rounded-full bg-white px-3 py-1.5 text-xs font-bold text-emerald-700 shadow-sm">● Siap pesan</span>
                    </div>
                    <div class="relative mx-auto flex w-full max-w-sm items-center justify-center py-4" aria-hidden="true">
                        <div class="absolute h-56 w-56 rounded-full bg-orange-200/60 blur-2xl"></div>
                        <div class="relative flex h-56 w-56 items-center justify-center rounded-full border-[14px] border-white bg-orange-100 text-8xl shadow-2xl shadow-orange-200/70">🍜</div>
                        <span class="absolute right-4 top-4 flex h-16 w-16 items-center justify-center rounded-2xl border-4 border-white bg-white text-4xl shadow-lg">🥤</span>
                        <span class="absolute bottom-3 left-2 flex h-16 w-16 items-center justify-center rounded-2xl border-4 border-white bg-white text-4xl shadow-lg">🥪</span>
                    </div>
                    <div class="relative rounded-2xl border border-white bg-white/90 p-4 shadow-lg shadow-orange-100/70 backdrop-blur">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wide text-orange-600">Dari pesan sampai diantar</p>
                                <p class="mt-1 font-bold text-slate-900">Tinggal pilih, kami antar.</p>
                            </div>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-xl">🛵</span>
                        </div>
                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full w-2/3 rounded-full bg-orange-500"></div></div>
                    </div>
                </aside>
            </section>

            <section class="border-t border-slate-100 py-10 sm:py-14" aria-labelledby="featured-heading">
                <div class="flex flex-col gap-3 border-b border-slate-200 pb-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-orange-600">Dari kantin kampus</p>
                        <h2 id="featured-heading" class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Menu yang siap menemani harimu.</h2>
                    </div>
                    @if ($catalogAccess === 'catalog')
                        <a href="{{ route('mahasiswa.katalog.index') }}" class="text-sm font-bold text-orange-600 underline decoration-orange-200 underline-offset-4 hover:text-orange-700">Jelajahi katalog →</a>
                    @elseif ($catalogAccess === 'dashboard')
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-orange-600 underline decoration-orange-200 underline-offset-4 hover:text-orange-700">Buka dashboard →</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-orange-600 underline decoration-orange-200 underline-offset-4 hover:text-orange-700">Masuk untuk pesan →</a>
                    @endif
                </div>

                @if ($featuredMenus->isNotEmpty())
                    <div class="grid gap-5 pt-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($featuredMenus as $menu)
                            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-lg hover:shadow-orange-100/70">
                                @if ($menu->foto)
                                    <img src="{{ asset('storage/' . $menu->foto) }}" alt="{{ $menu->nama_menu }}" class="h-52 w-full object-cover">
                                @else
                                    <div class="flex h-52 items-center justify-center bg-gradient-to-br from-orange-50 to-amber-100 text-6xl" aria-label="Ilustrasi menu tanpa foto">🍽️</div>
                                @endif
                                <div class="p-5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700">{{ $menu->kategori }}</span>
                                        <span class="text-xs font-medium text-slate-500">Tersedia · Stok {{ $menu->stok }}</span>
                                    </div>
                                    <p class="mt-3 text-xs font-semibold text-slate-500">{{ $menu->canteen?->nama_kantin ?? 'Kantin kampus' }}</p>
                                    <h3 class="mt-1 text-lg font-bold text-slate-900">{{ $menu->nama_menu }}</h3>
                                    @if ($menu->deskripsi)
                                        <p class="mt-1 min-h-10 text-sm leading-5 text-slate-500">{{ \Illuminate\Support\Str::limit($menu->deskripsi, 75) }}</p>
                                    @endif
                                    <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                        <span class="font-extrabold text-orange-600">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                        @if ($catalogAccess === 'catalog')
                                            <a href="{{ route('mahasiswa.katalog.index', ['kantin' => $menu->canteen_id]) }}" class="rounded-lg bg-orange-500 px-3 py-2 text-xs font-bold text-white transition hover:bg-orange-600">Lihat menu</a>
                                        @elseif ($catalogAccess === 'dashboard')
                                            <a href="{{ url('/dashboard') }}" class="rounded-lg bg-orange-500 px-3 py-2 text-xs font-bold text-white transition hover:bg-orange-600">Dashboard</a>
                                        @else
                                            <a href="{{ route('login') }}" class="rounded-lg bg-orange-500 px-3 py-2 text-xs font-bold text-white transition hover:bg-orange-600">Masuk untuk pesan</a>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                        <span class="text-4xl" aria-hidden="true">🍱</span>
                        <p class="mt-3 font-semibold text-slate-700">Menu kantin akan tampil di sini.</p>
                        <p class="mt-1 text-sm text-slate-500">Admin kantin sedang memperbarui pilihan yang tersedia.</p>
                    </div>
                @endif
            </section>

            <section class="rounded-3xl bg-slate-950 px-6 py-9 text-white sm:px-9 sm:py-11" aria-labelledby="steps-heading">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-orange-300">Pesan dengan mudah</p>
                    <h2 id="steps-heading" class="mt-2 text-3xl font-extrabold tracking-tight">Tiga langkah, makanan sampai.</h2>
                </div>
                <ol class="mt-7 grid gap-5 md:grid-cols-3">
                    <li class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500 text-sm font-extrabold">01</span>
                        <h3 class="mt-4 font-bold">Pilih menu</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-300">Cari makanan atau minuman dari toko kantin favoritmu.</p>
                    </li>
                    <li class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500 text-sm font-extrabold">02</span>
                        <h3 class="mt-4 font-bold">Checkout & lokasi antar</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-300">Tentukan gedung atau ruang tujuan dan tambahkan catatan.</p>
                    </li>
                    <li class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500 text-sm font-extrabold">03</span>
                        <h3 class="mt-4 font-bold">Diantar ke lokasi</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-300">Pantau status pesanan sementara petugas mengantar.</p>
                    </li>
                </ol>
            </section>

            <section class="my-10 flex flex-col gap-6 rounded-3xl bg-orange-500 px-6 py-8 text-white shadow-lg shadow-orange-100 sm:my-14 sm:flex-row sm:items-center sm:justify-between sm:px-9 sm:py-10">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-orange-100">Jajan kampus, tanpa repot</p>
                    <h2 class="mt-2 max-w-2xl text-3xl font-extrabold leading-tight sm:text-4xl">Pilih kantin. Pesan dulu. Kami antar.</h2>
                    <p class="mt-3 text-sm text-orange-50">Nikmati waktu istirahatmu dengan lebih santai.</p>
                </div>
                <div class="flex shrink-0 flex-wrap gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="rounded-xl bg-slate-950 px-5 py-3 text-sm font-bold text-white transition hover:bg-slate-800">Buka dashboard →</a>
                        @if (auth()->user()->role === 'mahasiswa')
                            <a href="{{ route('mahasiswa.katalog.index') }}" class="self-center text-sm font-bold text-white underline decoration-white/60 underline-offset-4">Lihat katalog</a>
                        @endif
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-xl bg-slate-950 px-5 py-3 text-sm font-bold text-white transition hover:bg-slate-800">Daftar sekarang →</a>
                        @endif
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="self-center text-sm font-bold text-white underline decoration-white/60 underline-offset-4">Masuk</a>
                        @endif
                    @endauth
                </div>
            </section>
        </main>
        <footer class="bg-slate-950 text-slate-300">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-6 text-xs sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-10">
                <span class="font-bold text-white">Kantin<span class="text-orange-400">Kita</span> <span class="font-normal text-slate-400">· Portal kantin kampus</span></span>
                <span>© {{ date('Y') }} KantinKita</span>
            </div>
        </footer>
    </body>
</html>
