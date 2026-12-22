<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Canteen;
use App\Models\Menu;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'kategori' => ['nullable', 'in:Makanan,Minuman,Camilan'],
            'kantin' => ['nullable', 'integer', 'exists:canteens,id'],
        ]);

        $kategori = $filters['kategori'] ?? null;
        $canteenId = $filters['kantin'] ?? null;
        $query = Menu::with('canteen')->where('stok', '>', 0);

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        if ($canteenId) {
            $query->where('canteen_id', $canteenId);
        }

        $menus = $query->latest()->paginate(9);
        $menus->appends($filters);
        $canteens = Canteen::withCount([
            'menus as menu_tersedia_count' => function ($query) {
                $query->where('stok', '>', 0);
            },
        ])->orderBy('nama_kantin')->get();
        $selectedCanteen = $canteenId ? Canteen::findOrFail($canteenId) : null;

        return view('mahasiswa.katalog.index', compact(
            'menus',
            'kategori',
            'canteens',
            'canteenId',
            'selectedCanteen'
        ));
    }
}