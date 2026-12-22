<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Menu Makanan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="canteen_id" class="block font-medium text-sm text-gray-700">Toko Kantin</label>
                        <select id="canteen_id" name="canteen_id" class="w-full mt-1 p-2 border rounded-md" required>
                            @foreach ($canteens as $canteen)
                                <option value="{{ $canteen->id }}" {{ old('canteen_id', $menu->canteen_id) == $canteen->id ? 'selected' : '' }}>
                                    {{ $canteen->nama_kantin }}
                                </option>
                            @endforeach
                        </select>
                        @error('canteen_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Nama Menu</label>
                        <input type="text" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" class="w-full mt-1 p-2 border rounded-md" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Kategori</label>
                            <select name="kategori" class="w-full mt-1 p-2 border rounded-md" required>
                                <option value="Makanan" {{ $menu->kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                <option value="Minuman" {{ $menu->kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                <option value="Camilan" {{ $menu->kategori == 'Camilan' ? 'selected' : '' }}>Camilan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Harga (Rp)</label>
                            <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}" class="w-full mt-1 p-2 border rounded-md" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok', $menu->stok) }}" class="w-full mt-1 p-2 border rounded-md" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Foto Menu (Biarkan kosong jika tidak diubah)</label>
                        @if ($menu->foto)
                            <img src="{{ asset('storage/' . $menu->foto) }}" class="w-20 h-20 object-cover mb-2 rounded-md">
                        @endif
                        <input type="file" name="foto" class="w-full mt-1 p-2 border rounded-md">
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium text-sm text-gray-700">Deskripsi</label>
                        <textarea name="deskripsi" class="w-full mt-1 p-2 border rounded-md" rows="3">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('admin.menus.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-orange-700 text-white rounded-md hover:bg-orange-800">Update Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>