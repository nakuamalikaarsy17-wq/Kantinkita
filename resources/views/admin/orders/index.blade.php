<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pesanan Masuk - Admin Kantin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
            @endif

            <div class="space-y-6">
                @forelse ($orders as $order)
                    <div class="bg-white p-6 rounded-lg shadow border">
                        <div class="flex justify-between border-b pb-4 mb-4">
                            <div>
                                <h3 class="font-bold">Pemesan: {{ $order->user->name }} ({{ $order->user->no_hp }})</h3>
                                <p class="text-sm text-gray-600">Lokasi: {{ $order->lokasi_pengantaran }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full text-xs font-bold uppercase">{{ $order->status }}</span>
                            </div>
                        </div>

                        <ul class="text-sm mb-4 space-y-1">
                            @foreach ($order->orderDetails as $detail)
                                <li>{{ $detail->jumlah }}x {{ $detail->menu->nama_menu }} (Rp {{ number_format($detail->subtotal, 0, ',', '.') }})</li>
                            @endforeach
                        </ul>

                        <form action="{{ route('admin.orders.updateEstimasi', $order->id) }}" method="POST" class="flex gap-2 items-end border-t pt-4">
                            @csrf
                            @method('PATCH')
                            <div class="w-1/3">
                                <label class="block text-xs font-bold text-gray-700">Status Pesanan</label>
                                <select name="status" class="w-full text-sm border-gray-300 rounded-md">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="diantar" {{ $order->status == 'diantar' ? 'selected' : '' }}>Diantar</option>
                                </select>
                            </div>
                            <div class="w-1/2">
                                <label class="block text-xs font-bold text-gray-700">Estimasi Tiba (Contoh: 15 Menit / 10:30 WIB)</label>
                                <input type="text" name="estimasi_waktu" value="{{ $order->estimasi_waktu }}" placeholder="Contoh: 15 Menit" class="w-full text-sm border-gray-300 rounded-md" required>
                            </div>
                            <button type="submit" class="bg-orange-700 text-white px-4 py-2 rounded-md text-sm font-bold hover:bg-orange-800">Simpan</button>
                        </form>
                    </div>
                @empty
                    <div class="p-4 bg-white text-center text-gray-500 rounded-lg">Belum ada pesanan masuk.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>