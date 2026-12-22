<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Menu Makanan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center mb-6">
                    <div>
                        <h3 class="text-lg font-bold">Daftar Menu Kantin</h3>
                        <a href="{{ route('admin.canteens.index') }}" class="mt-1 inline-block text-sm font-semibold text-orange-700 hover:text-orange-800">Kelola toko kantin</a>
                    </div>
                    <a href="{{ route('admin.menus.create') }}" class="px-4 py-2 bg-orange-700 text-white rounded-md hover:bg-orange-800 text-center">
                        + Tambah Menu Baru
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="p-3">Foto</th>
                                <th class="p-3">Nama Menu</th>
                                <th class="p-3">Toko</th>
                                <th class="p-3">Kategori</th>
                                <th class="p-3">Harga</th>
                                <th class="p-3">Stok</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($menus as $menu)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3">
                                        @if ($menu->foto)
                                            <img src="{{ asset('storage/' . $menu->foto) }}" class="w-12 h-12 object-cover rounded-md">
                                        @else
                                            <span class="text-xs text-gray-400">Tanpa Foto</span>
                                        @endif
                                    </td>
                                    <td class="p-3 font-semibold">{{ $menu->nama_menu }}</td>
                                    <td class="p-3">{{ $menu->canteen?->nama_kantin ?? '—' }}</td>
                                    <td class="p-3"><span class="px-2 py-1 bg-orange-100 text-orange-800 rounded-full text-xs">{{ $menu->kategori }}</span></td>
                                    <td class="p-3">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                    <td class="p-3">{{ $menu->stok }}</td>
                                    <td class="p-3 text-center flex justify-center space-x-2">
                                        <a href="{{ route('admin.menus.edit', $menu->id) }}" class="px-3 py-1 bg-orange-700 text-white rounded text-sm hover:bg-orange-800">Edit</a>
                                        <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-sm hover:bg-red-700">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-4 text-center text-gray-500">Belum ada menu yang ditambahkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $menus->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>