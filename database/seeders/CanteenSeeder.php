<?php

namespace Database\Seeders;

use App\Models\Canteen;
use Illuminate\Database\Seeder;

class CanteenSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            [
                'nama_kantin' => 'Eko Kantin',
                'lokasi' => 'Gedung A',
                'deskripsi' => 'Menu rumahan dan makanan favorit mahasiswa.',
            ],
            [
                'nama_kantin' => 'Kantin Bu Sari',
                'lokasi' => 'Gedung B',
                'deskripsi' => 'Aneka camilan dan minuman segar.',
            ],
            [
                'nama_kantin' => 'Kantin Sejahtera',
                'lokasi' => 'Area Tengah',
                'deskripsi' => 'Pilihan makanan hangat untuk waktu istirahat.',
            ],
        ] as $canteen) {
            Canteen::firstOrCreate(
                ['nama_kantin' => $canteen['nama_kantin']],
                $canteen
            );
        }
    }
}
