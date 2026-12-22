<?php

namespace Database\Seeders;

use App\Models\Canteen;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $canteens = [];

        foreach (['Eko Kantin', 'Kantin Bu Sari', 'Kantin Sejahtera'] as $name) {
            $canteens[$name] = Canteen::firstOrCreate(['nama_kantin' => $name]);
        }

        $menus = [
            // Makanan
            [
                'canteen_id' => $canteens['Eko Kantin']->id,
                'nama_menu' => 'Nasi Goreng Spesial',
                'kategori'  => 'Makanan',
                'harga'     => 15000,
                'stok'      => 30,
                'deskripsi' => 'Nasi goreng dengan telur ceplok, suwiran ayam, dan kerupuk.',
                'foto'      => null,
            ],
            [
                'canteen_id' => $canteens['Eko Kantin']->id,
                'nama_menu' => 'Ayam Geprek Sambal Korek',
                'kategori'  => 'Makanan',
                'harga'     => 13000,
                'stok'      => 25,
                'deskripsi' => 'Ayam crispy digeprek dengan sambal korek pedas gurih + nasi hangat.',
                'foto'      => null,
            ],
            [
                'canteen_id' => $canteens['Eko Kantin']->id,
                'nama_menu' => 'Mie Goreng Kantin',
                'kategori'  => 'Makanan',
                'harga'     => 10000,
                'stok'      => 40,
                'deskripsi' => 'Mie goreng telur dengan sayur sawi segar dan taburan bawang goreng.',
                'foto'      => null,
            ],

            // Minuman
            [
                'canteen_id' => $canteens['Eko Kantin']->id,
                'nama_menu' => 'Es Teh Manis',
                'kategori'  => 'Minuman',
                'harga'     => 4000,
                'stok'      => 50,
                'deskripsi' => 'Es teh manis segar pelepas dahaga.',
                'foto'      => null,
            ],
            [
                'canteen_id' => $canteens['Eko Kantin']->id,
                'nama_menu' => 'Es Jeruk Peras',
                'kategori'  => 'Minuman',
                'harga'     => 5000,
                'stok'      => 35,
                'deskripsi' => 'Jeruk peras asli dengan es batu dingin.',
                'foto'      => null,
            ],
            [
                'canteen_id' => $canteens['Eko Kantin']->id,
                'nama_menu' => 'Kopi Hitam Mantap',
                'kategori'  => 'Minuman',
                'harga'     => 4000,
                'stok'      => 30,
                'deskripsi' => 'Kopi hitam panas penyemangat kuliah pagi.',
                'foto'      => null,
            ],

            // Camilan
            [
                'canteen_id' => $canteens['Eko Kantin']->id,
                'nama_menu' => 'Gorengan Aneka Rasa (3 pcs)',
                'kategori'  => 'Camilan',
                'harga'     => 5000,
                'stok'      => 60,
                'deskripsi' => 'Pilihan bakwan, tempe mendoan, atau tahu isi renyah.',
                'foto'      => null,
            ],
            [
                'canteen_id' => $canteens['Eko Kantin']->id,
                'nama_menu' => 'Roti Bakar Cokelat Keju',
                'kategori'  => 'Camilan',
                'harga'     => 12000,
                'stok'      => 20,
                'deskripsi' => 'Roti bakar empuk dengan isian cokelat lumer dan parutan keju melimpah.',
                'foto'      => null,
            ],
            [
                'canteen_id' => $canteens['Kantin Bu Sari']->id,
                'nama_menu' => 'Siomay Komplit',
                'kategori' => 'Makanan',
                'harga' => 12000,
                'stok' => 20,
                'deskripsi' => 'Siomay dengan tahu, kentang, dan bumbu kacang.',
                'foto' => null,
            ],
            [
                'canteen_id' => $canteens['Kantin Bu Sari']->id,
                'nama_menu' => 'Es Cokelat Bu Sari',
                'kategori' => 'Minuman',
                'harga' => 7000,
                'stok' => 25,
                'deskripsi' => 'Minuman cokelat dingin yang creamy dan menyegarkan.',
                'foto' => null,
            ],
            [
                'canteen_id' => $canteens['Kantin Sejahtera']->id,
                'nama_menu' => 'Soto Ayam Sejahtera',
                'kategori' => 'Makanan',
                'harga' => 15000,
                'stok' => 18,
                'deskripsi' => 'Soto ayam hangat dengan nasi dan pelengkap.',
                'foto' => null,
            ],
            [
                'canteen_id' => $canteens['Kantin Sejahtera']->id,
                'nama_menu' => 'Pisang Goreng Sejahtera',
                'kategori' => 'Camilan',
                'harga' => 6000,
                'stok' => 30,
                'deskripsi' => 'Pisang goreng renyah untuk teman bersantai.',
                'foto' => null,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::firstOrCreate(
                [
                    'nama_menu' => $menu['nama_menu'],
                    'canteen_id' => $menu['canteen_id'],
                ],
                $menu
            );
        }
    }
}