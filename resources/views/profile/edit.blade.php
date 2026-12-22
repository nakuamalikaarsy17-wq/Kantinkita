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
                    
                    <!-- Nama Menu -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Nama Menu</label>
                        <input type="text" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" class="w-full mt-1 p-2 border rounded-md focus:ring-indigo-500 focus:border-indigo-500" required>
                        @error('nama_menu') 
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- Kategori & Harga -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Kategori</label>
                            <select name="kategori" class="w-full mt-1 p-2 border rounded-md focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option value="Makanan" {{ old('kategori', $menu->kategori) == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                <option value="Minuman" {{ old('kategori', $menu->kategori) == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                <option value="Camilan" {{ old('kategori', $menu->kategori) == 'Camilan' ? 'selected' : '' }}>Camilan</option>
                            </select>
                            @error('kategori') 
                                <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">Harga (Rp)</label>
                            <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}" class="w-full mt-1 p-2 border rounded-md focus:ring-indigo-500 focus:border-indigo-500" required min="0">
                            @error('harga') 
                                <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>
                    </div>

                    <!-- Stok -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok', $menu->stok) }}" class="w-full mt-1 p-2 border rounded-md focus:ring-indigo-500 focus:border-indigo-500" required min="0">
                        @error('stok') 
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- Foto Menu -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Foto Menu (Biarkan kosong jika tidak ingin mengubah foto)</label>
                        
                        @if ($menu->foto)
                            <div class="my-2">
                                <span class="text-xs text-gray-500 block mb-1">Foto Saat Ini:</span>
                                <img src="{{ asset('storage/' . $menu->foto) }}" alt="{{ $menu->nama_menu }}" class="w-24 h-24 object-cover rounded-md border shadow-sm">
                            </div>
                        @else
                            <div class="my-2 text-xs text-gray-400 italic">
                                Belum ada foto untuk menu ini.
                            </div>
                        @endif

                        <input type="file" name="foto" class="w-full mt-1 p-2 border rounded-md text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @error('foto') 
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-6">
                        <label class="block font-medium text-sm text-gray-700">Deskripsi Menu</label>
                        <textarea name="deskripsi" class="w-full mt-1 p-2 border rounded-md focus:ring-indigo-500 focus:border-indigo-500" rows="3">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                        @error('deskripsi') 
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex justify-between items-center pt-4 border-t">
                        <a href="{{ route('admin.menus.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md text-sm font-semibold hover:bg-gray-600 transition duration-150">
                            Batal
                        </a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700 transition duration-150">
                            Update Menu
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>