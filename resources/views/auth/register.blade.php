<x-guest-layout>
    <div class="mb-7 border-b border-slate-200 pb-5">
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-orange-600">Akses akun</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Buat akun KantinKita</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Isi data berikut untuk menggunakan layanan kantin kampus.</p>
    </div>
    <form method="POST" action="{{ route('register') }}" class="grid grid-cols-1 gap-x-5 gap-y-4 sm:grid-cols-2">
        @csrf

        <!-- Name -->
        <div class="min-w-0">
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="min-w-0">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- No HP -->
        <div class="min-w-0">
            <x-input-label for="no_hp" :value="__('No. WhatsApp / HP')" />
            <x-text-input id="no_hp" class="block mt-1 w-full" type="text" name="no_hp" :value="old('no_hp')" placeholder="Contoh: 081234567890" />
            <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
        </div>

        <!-- Role / Hak Akses -->
        <div class="min-w-0">
            <x-input-label for="role" :value="__('Daftar Sebagai (Role)')" />
            <select id="role" name="role" class="mt-1 block w-full rounded-xl border-slate-200 bg-white shadow-sm focus:border-orange-500 focus:ring-orange-500" required>
                <option value="" disabled selected>-- Pilih Role User --</option>
                <option value="mahasiswa" {{ old('role') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa (Pembeli)</option>
                <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas Kantin (Pengantar)</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin Kantin (Kelola Menu)</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="min-w-0">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="min-w-0">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-end gap-4 border-t border-slate-200 pt-5 sm:col-span-2">
            <a class="text-sm font-medium text-slate-600 underline decoration-orange-300 underline-offset-4 transition hover:text-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2" href="{{ route('login') }}">
                {{ __('Sudah punya akun?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Daftar Akun') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>