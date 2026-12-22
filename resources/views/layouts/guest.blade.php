<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>KantinKita — Portal kantin kampus</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=caveat:500,600&family=dm-sans:400,500,600,700&family=dm-serif-display:400&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <main class="mx-auto flex min-h-screen max-w-[90rem] items-center px-0 sm:px-6 sm:py-8 lg:px-10">
            <div class="grid min-h-[min(54rem,calc(100vh-4rem))] w-full overflow-hidden bg-white shadow-xl shadow-slate-200/70 sm:rounded-3xl md:grid-cols-[0.9fr_1.1fr]">
                <aside class="relative flex flex-col justify-between overflow-hidden border-b border-slate-800 bg-slate-950 p-6 text-white sm:rounded-t-3xl sm:p-9 md:rounded-l-3xl md:rounded-tr-none md:border-b-0 md:border-r lg:p-12">
                    <div class="pointer-events-none absolute -right-20 top-20 h-72 w-72 rounded-full border-[38px] border-orange-500/15"></div>
                    <div class="pointer-events-none absolute -bottom-28 -left-20 h-72 w-72 rounded-full bg-orange-500/20 blur-3xl"></div>
                    <div class="relative">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-3" aria-label="KantinKita beranda">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500 text-sm font-bold text-white">K</span>
                            <span class="text-lg font-bold tracking-tight text-white">Kantin<span class="text-orange-400">Kita</span></span>
                        </a>
                        <div class="mt-8 flex h-32 items-center justify-center gap-3 rounded-2xl border border-white/10 bg-gradient-to-br from-slate-800 to-slate-900 text-5xl shadow-inner sm:mt-12 sm:h-48 sm:text-6xl" aria-hidden="true">
                            <span class="-rotate-12">🍜</span><span class="translate-y-3 rotate-6">🥤</span><span class="-translate-y-2 rotate-12">🥪</span>
                        </div>
                        <p class="mt-7 max-w-sm text-xs font-bold uppercase tracking-[0.2em] text-orange-300">Pesan lebih awal, santai lebih lama</p>
                        <p class="mt-3 max-w-sm text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Semua kantin kampus, satu tempat.</p>
                        <p class="mt-3 max-w-sm text-sm leading-6 text-slate-300 sm:mt-4">Pilih menu favorit, pesan sebelum jeda kelas, dan terima langsung di lokasi kampus.</p>
                    </div>
                    <div class="relative mt-5 border-t border-white/10 pt-4 sm:mt-10 sm:pt-5">
                        <p class="hidden text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400 sm:block">Layanan KantinKita</p>
                        <ul class="mt-3 hidden divide-y divide-white/10 text-sm sm:block">
                            <li class="flex justify-between py-2.5"><span class="text-slate-200">Pre-order makanan & minuman</span><span class="font-mono text-orange-300">01</span></li>
                            <li class="flex justify-between py-2.5"><span class="text-slate-200">Pengantaran di lingkungan kampus</span><span class="font-mono text-orange-300">02</span></li>
                        </ul>
                        <a href="{{ url('/') }}" class="inline-block text-xs font-semibold text-slate-300 underline decoration-orange-400 underline-offset-4 hover:text-white sm:mt-5">Kembali ke beranda</a>
                    </div>
                </aside>
                <section class="flex items-center bg-white px-6 py-8 sm:px-10 sm:py-10 lg:px-14">
                    <div class="mx-auto w-full max-w-2xl">
                        {{ $slot }}
                    </div>
                </section>
            </div>
        </main>
    </body>
</html>
