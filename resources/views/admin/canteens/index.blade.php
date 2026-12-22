<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Toko Kantin</h2>
                <p class="mt-1 text-sm text-gray-500">Buat toko dan atur menu yang dijual di setiap toko.</p>
            </div>
            <a href="{{ route('admin.canteens.create') }}" class="rounded-md bg-orange-700 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-orange-800">
                + Tambah Toko
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="rounded-lg bg-green-100 p-4 text-sm text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="rounded-lg bg-red-100 p-4 text-sm text-red-800">{{ session('error') }}</div>
            @endif

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="p-4">Nama Toko</th>
                                <th class="p-4">Lokasi</th>
                                <th class="p-4 text-center">Jumlah Menu</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($canteens as $canteen)
                                <tr class="border-t">
                                    <td class="p-4 font-semibold text-gray-900">{{ $canteen->nama_kantin }}</td>
                                    <td class="p-4 text-sm text-gray-600">{{ $canteen->lokasi ?: 'Belum diisi' }}</td>
                                    <td class="p-4 text-center">
                                        <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700">{{ $canteen->menus_count }} menu</span>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('admin.canteens.edit', $canteen) }}" class="rounded bg-orange-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-orange-800">Edit</a>
                                            <form action="{{ route('admin.canteens.destroy', $canteen) }}" method="POST" onsubmit="return confirm('Hapus toko {{ $canteen->nama_kantin }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-sm text-gray-500">Belum ada toko kantin.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $canteens->links() }}</div>
            </div>

            <a href="{{ route('admin.menus.index') }}" class="inline-flex text-sm font-semibold text-orange-700 hover:text-orange-800">← Kembali ke daftar menu</a>
        </div>
    </div>
</x-app-layout>
