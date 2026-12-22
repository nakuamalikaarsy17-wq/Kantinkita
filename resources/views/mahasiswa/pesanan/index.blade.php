<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-orange-600">Perjalanan pesanannya</p>
            <h2 class="mt-1 text-2xl font-extrabold leading-tight text-slate-900">{{ __('Riwayat & Status Pesanan Saya') }}</h2>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-5xl space-y-5 px-4 sm:px-6 lg:px-8">
            @forelse ($orders as $order)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-col justify-between gap-4 bg-orange-500 px-5 py-5 text-white sm:flex-row sm:items-center sm:px-7">
                        <div>
                            <p class="text-xs font-semibold text-orange-100">PESANAN #{{ $order->id }} · {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                            <h3 class="mt-1 text-lg font-bold">📍 {{ $order->lokasi_pengantaran }}</h3>
                            @if ($order->estimasi_waktu)
                                <p class="mt-2 inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">Estimasi tiba: {{ $order->estimasi_waktu }}</p>
                            @endif
                        </div>
                        <div>
                            @if ($order->status == 'pending')
                                <span class="inline-flex rounded-full bg-white px-3 py-1.5 text-xs font-bold uppercase text-orange-700">Menunggu konfirmasi</span>
                            @elseif ($order->status == 'diproses')
                                <span class="inline-flex rounded-full bg-white px-3 py-1.5 text-xs font-bold uppercase text-orange-700">Diproses di kantin</span>
                            @elseif ($order->status == 'diantar')
                                <span class="inline-flex rounded-full bg-white px-3 py-1.5 text-xs font-bold uppercase text-orange-700">Sedang diantar</span>
                            @elseif ($order->status == 'selesai')
                                <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold uppercase text-emerald-800">Selesai</span>
                            @else
                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1.5 text-xs font-bold uppercase text-red-700">Dibatalkan</span>
                            @endif
                        </div>
                    </div>

                    <div class="px-5 py-5 sm:px-7">
                        <ul class="space-y-3 text-sm text-slate-600">
                            @foreach ($order->orderDetails as $detail)
                                <li class="flex justify-between gap-4">
                                    <span>{{ $detail->jumlah }}x <strong class="text-slate-800">{{ $detail->menu->nama_menu ?? 'Menu Dihapus' }}</strong></span>
                                    <span class="shrink-0">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-5 flex flex-col justify-between gap-4 border-t border-slate-100 pt-4 sm:flex-row sm:items-end">
                            <div>
                                <span class="block text-xs text-slate-500">Total bayar · COD</span>
                                <span class="text-xl font-extrabold text-slate-900">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                @if ($order->petugas)
                                    <span class="mt-1 block text-xs text-slate-500">Petugas: <strong class="text-slate-700">{{ $order->petugas->name }}</strong> · {{ $order->petugas->no_hp ?? '-' }}</span>
                                @endif
                            </div>
                            <a href="{{ route('mahasiswa.pesanan.show', $order->id) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-orange-200 px-4 py-2.5 text-sm font-bold text-orange-700 transition hover:border-orange-500 hover:bg-orange-50">
                                Lihat detail pesanan <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <span class="text-5xl" aria-hidden="true">📦</span>
                    <p class="mt-4 font-bold text-slate-800">Belum ada pesanan</p>
                    <p class="mt-1 text-sm text-slate-500">Pesanan yang kamu buat akan muncul di sini.</p>
                    <a href="{{ route('mahasiswa.katalog.index') }}" class="mt-5 inline-flex rounded-xl bg-orange-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-orange-600">Pesan makanan sekarang</a>
                </div>
            @endforelse
            <div class="pt-2">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>
