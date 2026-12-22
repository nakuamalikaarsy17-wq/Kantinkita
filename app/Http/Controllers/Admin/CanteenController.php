<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Canteen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CanteenController extends Controller
{
    public function index()
    {
        $canteens = Canteen::withCount('menus')
            ->orderBy('nama_kantin')
            ->paginate(10);

        return view('admin.canteens.index', compact('canteens'));
    }

    public function create()
    {
        return view('admin.canteens.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kantin' => ['required', 'string', 'max:100', 'unique:canteens,nama_kantin'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);

        Canteen::create($data);

        return redirect()->route('admin.canteens.index')
            ->with('success', 'Toko kantin berhasil ditambahkan.');
    }

    public function edit(Canteen $canteen)
    {
        return view('admin.canteens.edit', compact('canteen'));
    }

    public function update(Request $request, Canteen $canteen)
    {
        $data = $request->validate([
            'nama_kantin' => [
                'required',
                'string',
                'max:100',
                Rule::unique('canteens', 'nama_kantin')->ignore($canteen->id),
            ],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);

        $canteen->update($data);

        return redirect()->route('admin.canteens.index')
            ->with('success', 'Informasi toko kantin berhasil diperbarui.');
    }

    public function destroy(Canteen $canteen)
    {
        if ($canteen->menus()->exists()) {
            return redirect()->route('admin.canteens.index')
                ->with('error', 'Toko ini masih memiliki menu. Pindahkan atau hapus menunya terlebih dahulu.');
        }

        $canteen->delete();

        return redirect()->route('admin.canteens.index')
            ->with('success', 'Toko kantin berhasil dihapus.');
    }
}
