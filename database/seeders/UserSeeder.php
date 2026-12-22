<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Kantin
        User::create([
            'name' => 'Admin Kantin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'no_hp' => '081234567890',
        ]);

        // Petugas Pengantar
        User::create([
            'name' => 'Petugas Pengantar',
            'email' => 'petugas@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'no_hp' => '089876543210',
        ]);

        // Mahasiswa Pembeli
        User::create([
            'name' => 'Mahasiswa Dummy',
            'email' => 'mahasiswa@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'no_hp' => '085512344321',
        ]);
    }
}