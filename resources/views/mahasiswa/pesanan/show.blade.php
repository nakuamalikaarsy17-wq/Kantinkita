@php
    $statusSteps = ['pending', 'diproses', 'diantar', 'selesai'];
    $currentStep = array_search($order->status, $statusSteps, true);
    $currentStep = $currentStep === false ? -1 : $currentStep;
    $progressLabels = [
        ['title' => 'Pesanan diterima', 'description' => 'Pesananmu tercatat dan menunggu konfirmasi kantin.'],
        ['title' => 'Sedang disiapkan', 'description' => 'Kantin menyiapkan makanan dan minuman pilihanmu.'],
        ['title' => 'Dalam perjalanan', 'description' => 'Petugas sedang mengantar pesanan ke lokasimu.'],
        ['title' => 'Pesanan selesai', 'description' => 'Pesanan sudah tiba. Selamat menikmati!'],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-orange-600">Pantau pengantaran</p>
                <h2 class="mt-1 text-2xl font-extrabold leading-tight text-slate-900">{{ __('Detail Pesanan #' . $order->id) }}</h2>
            </div>
            <a href="{{ route('mahasiswa.pesanan.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-orange-600">← Kembali ke riwayat</a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="relative isolate overflow-hidden rounded-3xl bg-orange-500 px-6 py-7 text-white shadow-lg shadow-orange-100 sm:px-9 sm:py-9">
                <div class="pointer-events-none absolute -right-8 -top-20 h-56 w-56 rounded-full border-[30px] border-white/15"></div>
                <div class="relative flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-orange-100">PESANAN #{{ $order->id }}</p>
                        <h1 class="mt-2 text-2xl font-extrabold sm:text-3xl">
                            @if ($order->status == 'pending')
                                Pesanan menunggu konfirmasi
                            @elseif ($order->status == 'diproses')
                                Pesanan sedang disiapkan
                            @elseif ($order->status == 'diantar')
                                Pesanan sedang menuju lokasimu
                            @elseif ($order->status == 'selesai')
                                Pesanan sudah sampai!
                            @else
                                Pesanan dibatalkan
                            @endif
                        </h1>
                        <p class="mt-2 text-sm text-orange-50">{{ $order->created_at->format('d F Y, H:i') }} WIB</p>
                    </div>
                    <div class="rounded-2xl bg-white/15 px-5 py-4">
                        <p class="text-xs font-semibold text-orange-100">Estimasi tiba</p>
                        <p class="mt-1 text-lg font-extrabold">{{ $order->estimasi_waktu ?: 'Menunggu estimasi' }}</p>
                    </div>
                </div>
            </section>

            @if ($order->status === 'dibatalkan')
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-700">Pesanan ini dibatalkan.</div>
            @endif

            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[.9fr_1.1fr]">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-orange-600">Status terkini</p>
                    <h2 class="mt-1 text-lg font-bold text-slate-900">Tahapan pesanan</h2>
                    <ol class="mt-6">
                        @foreach ($progressLabels as $stepIndex => $step)
                            @php
                                $isComplete = $currentStep >= $stepIndex;
                                $isCurrent = $currentStep === $stepIndex;
                            @endphp
                            <li class="relative flex gap-4 pb-7 last:pb-0">
                                @if (!$loop->last)
                                    <span class="absolute left-[15px] top-8 h-[calc(100%-1rem)] w-0.5 {{ $currentStep > $stepIndex ? 'bg-orange-400' : 'bg-slate-200' }}" aria-hidden="true"></span>
                                @endif
                                <span class="relative z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-extrabold {{ $isComplete ? 'bg-orange-500 text-white' : 'border-2 border-slate-200 bg-white text-slate-400' }}">
                                    @if ($isComplete)
                                        ✓
                                    @else
                                        {{ str_pad($stepIndex + 1, 2, '0', STR_PAD_LEFT) }}
                                    @endif
                                </span>
                                <div class="pt-0.5">
                                    <h3 class="font-bold {{ $isCurrent ? 'text-orange-700' : ($isComplete ? 'text-slate-900' : 'text-slate-400') }}">{{ $step['title'] }}</h3>
                                    <p class="mt-1 text-sm leading-5 {{ $isComplete ? 'text-slate-500' : 'text-slate-400' }}">{{ $step['description'] }}</p>
                                    @if ($isCurrent)
                                        <span class="mt-2 inline-flex rounded-full bg-orange-50 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-orange-700">Sedang berlangsung</span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>

                <div class="space-y-6">
                    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-orange-600">Antar ke</p>
                        <h2 class="mt-2 text-lg font-bold text-slate-900">📍 {{ $order->lokasi_pengantaran }}</h2>
                        @if ($order->catatan)
                            <div class="mt-4 rounded-xl border border-orange-100 bg-orange-50 p-3 text-sm leading-6 text-orange-900"><strong>Catatan:</strong> {{ $order->catatan }}</div>
                        @endif
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-400">Petugas pengantar</p>
                            @if ($order->petugas)
                                <p class="mt-2 font-semibold text-slate-800">{{ $order->petugas->name }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $order->petugas->no_hp ?? 'No HP tidak tersedia' }}</p>
                            @else
                                <p class="mt-2 text-sm italic text-slate-500">Belum ada petugas yang mengambil pesanan.</p>
                            @endif
                        </div>
                    </section>

                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-orange-600">Isi pesanan</p>
                            <h2 class="mt-1 text-lg font-bold text-slate-900">Makanan & minuman</h2>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[34rem] text-left text-sm">
                                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold">Menu</th>
                                        <th class="px-4 py-3 font-semibold">Harga</th>
                                        <th class="px-4 py-3 font-semibold">Jumlah</th>
                                        <th class="px-5 py-3 text-right font-semibold">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($order->orderDetails as $detail)
                                        <tr>
                                            <td class="px-5 py-4 font-semibold text-slate-800">{{ $detail->menu->nama_menu ?? 'Menu Dihapus' }}</td>
                                            <td class="px-4 py-4 text-slate-600">Rp {{ number_format($detail->menu->harga ?? 0, 0, ',', '.') }}</td>
                                            <td class="px-4 py-4 text-slate-600">{{ $detail->jumlah }}</td>
                                            <td class="px-5 py-4 text-right font-semibold text-slate-800">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="flex justify-between gap-4 border-t border-slate-100 px-5 py-4 text-base font-extrabold sm:px-6">
                            <span class="text-slate-700">Total pembayaran · COD</span>
                            <span class="text-orange-600">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                        </div>
                    </section>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('mahasiswa.katalog.index') }}" class="inline-flex rounded-xl bg-orange-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-orange-600">Pesan lagi</a>
                <a href="{{ route('mahasiswa.pesanan.index') }}" class="inline-flex rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 transition hover:border-orange-300 hover:text-orange-600">Riwayat pesanan</a>
            </div>
        </div>
    </div>
</x-app-layout>
