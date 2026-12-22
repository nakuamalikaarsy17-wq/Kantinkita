<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pengantaran Pesanan - Petugas Kantin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filter Status -->
            <div class="flex flex-wrap gap-2 mb-6">
                <a href="{{ route('petugas.orders.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ !$status ? 'bg-orange-700 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }} border">Semua Status</a>
                <a href="{{ route('petugas.orders.index', ['status' => 'pending']) }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ $status == 'pending' ? 'bg-orange-700 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }} border">Pending</a>
                <a href="{{ route('petugas.orders.index', ['status' => 'diproses']) }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ $status == 'diproses' ? 'bg-orange-700 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }} border">Diproses</a>
                <a href="{{ route('petugas.orders.index', ['status' => 'diantar']) }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ $status == 'diantar' ? 'bg-orange-700 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }} border">Sedang Diantar</a>
                <a href="{{ route('petugas.orders.index', ['status' => 'selesai']) }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ $status == 'selesai' ? 'bg-green-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }} border">Selesai</a>
            </div>

            <!-- List Pesanan -->
            <div class="space-y-6">
                @forelse ($orders as $order)
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b pb-4 mb-4 gap-2">
                            <div>
                                <span class="text-xs text-gray-500">ID Pesanan: #{{ $order->id }} • {{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                                <h3 class="text-lg font-bold text-gray-800">Pemesan: {{ $order->user->name }} ({{ $order->user->no_hp ?? 'No HP -' }})</h3>
                                <p class="text-sm font-semibold text-orange-700">📍 Lokasi: {{ $order->lokasi_pengantaran }}</p>
                            </div>
                            
                            <!-- Badge Status -->
                            <div>
                                @if($order->status == 'pending')
                                    <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full font-bold text-xs uppercase">Pending</span>
                                @elseif($order->status == 'diproses')
                                    <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full font-bold text-xs uppercase">Diproses</span>
                                @elseif($order->status == 'diantar')
                                    <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full font-bold text-xs uppercase">Sedang Diantar</span>
                                @elseif($order->status == 'selesai')
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full font-bold text-xs uppercase">Selesai</span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full font-bold text-xs uppercase">Dibatalkan</span>
                                @endif
                            </div>
                        </div>

                        <!-- Item Makanan yang Dipesan -->
                        <div class="mb-4">
                            <h4 class="text-sm font-bold text-gray-700 mb-2">Item Pesanan:</h4>
                            <ul class="divide-y border rounded-lg p-3 bg-gray-50 text-sm space-y-1">
                                @foreach ($order->orderDetails as $detail)
                                    <li class="flex justify-between py-1">
                                        <span>{{ $detail->jumlah }}x <strong>{{ $detail->menu->nama_menu ?? 'Menu Dihapus' }}</strong></span>
                                        <span class="text-gray-600">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            @if($order->catatan)
                                <p class="text-xs bg-orange-50 text-orange-900 p-2 rounded mt-2 border border-orange-200">
                                    <strong>Catatan:</strong> "{{ $order->catatan }}"
                                </p>
                            @endif
                        </div>

                        <!-- Total & Aksi Petugas -->
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center pt-2 border-t gap-4">
                            <div>
                                <span class="text-xs text-gray-500 block">Total Pembayaran (COD):</span>
                                <span class="text-xl font-extrabold text-gray-900">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                                @if($order->petugas)
                                    <span class="text-xs text-gray-400 block mt-1">Pengantar: {{ $order->petugas->name }}</span>
                                @endif
                            </div>

                            <!-- Form Update Status -->
                            <form action="{{ route('petugas.orders.updateStatus', $order->id) }}" method="POST" class="flex items-center space-x-2">
                                @csrf
                                @method('PATCH')
                                
                                <select name="status" class="text-sm p-2 border rounded-md focus:ring-orange-700">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses (Dibuat)</option>
                                    <option value="diantar" {{ $order->status == 'diantar' ? 'selected' : '' }}>Diantar (Dalam Perjalanan)</option>
                                    <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai (Sampai)</option>
                                    <option value="dibatalkan" {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>

                                <button type="submit" class="px-4 py-2 bg-orange-700 text-white rounded-md text-sm font-semibold hover:bg-orange-800">
                                    Update Status
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-8 rounded-lg text-center text-gray-500 border">
                        Belum ada pesanan masuk.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>

        </div>
    </div>
</x-app-layout>