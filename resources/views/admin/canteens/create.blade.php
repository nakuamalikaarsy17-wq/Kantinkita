<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Toko Kantin</h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-6 shadow-sm sm:p-8">
                <form action="{{ route('admin.canteens.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="nama_kantin" class="block text-sm font-semibold text-gray-700">Nama Toko *</label>
                        <input id="nama_kantin" name="nama_kantin" value="{{ old('nama_kantin') }}" maxlength="100" required class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-orange-700 focus:ring-orange-700" placeholder="Contoh: Eko Kantin">
                        @error('nama_kantin') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="lokasi" class="block text-sm font-semibold text-gray-700">Lokasi</label>
                        <input id="lokasi" name="lokasi" value="{{ old('lokasi') }}" maxlength="255" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-orange-700 focus:ring-orange-700" placeholder="Contoh: Gedung A, lantai 1">
                        @error('lokasi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-sm font-semibold text-gray-700">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-orange-700 focus:ring-orange-700" placeholder="Ceritakan singkat tentang toko kantin ini">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-between border-t pt-5">
                        <a href="{{ route('admin.canteens.index') }}" class="rounded-md bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200">Batal</a>
                        <button type="submit" class="rounded-md bg-orange-700 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-800">Simpan Toko</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
