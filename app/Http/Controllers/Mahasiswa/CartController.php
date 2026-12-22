<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Tampilkan isi keranjang
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        return view('mahasiswa.cart.index', compact('cart', 'total'));
    }

    // Tambah item ke keranjang (Session)
    public function add(Request $request, $id)
    {
        $menu = Menu::with('canteen')->findOrFail($id);
        $cart = session()->get('cart', []);
        $canteenIdInCart = session('cart_canteen_id');

        if (!$canteenIdInCart && !empty($cart)) {
            $canteenIdInCart = Menu::whereIn('id', array_keys($cart))->value('canteen_id');
        }

        if ($canteenIdInCart && (int) $canteenIdInCart !== (int) $menu->canteen_id) {
            return redirect()->back()->with('error', 'Keranjang hanya bisa berisi menu dari satu toko. Selesaikan atau kosongkan keranjang sebelum memilih toko lain.');
        }

        if (isset($cart[$id])) {
            $cart[$id]['jumlah']++;
        } else {
            $cart[$id] = [
                'nama_menu' => $menu->nama_menu,
                'harga' => $menu->harga,
                'jumlah' => 1,
                'foto' => $menu->foto,
                'nama_kantin' => $menu->canteen->nama_kantin,
            ];
        }

        session()->put('cart', $cart);
        session()->put('cart_canteen_id', $menu->canteen_id);
        session()->put('cart_canteen_name', $menu->canteen->nama_kantin);

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan ke keranjang!');
    }

    // Update jumlah item di keranjang
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['jumlah'] = max(1, (int) $request->jumlah);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Keranjang berhasil diperbarui!');
    }

    // Hapus item dari keranjang
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);

            if (empty($cart)) {
                session()->forget(['cart', 'cart_canteen_id', 'cart_canteen_name']);
            } else {
                session()->put('cart', $cart);
            }
        }

        return redirect()->back()->with('success', 'Menu dihapus dari keranjang!');
    }

    // Proses Checkout & Pengantaran Pesanan
    public function checkout(Request $request)
    {
        $request->validate([
            'lokasi_pengantaran' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang belanja kamu masih kosong!');
        }

        $menus = Menu::whereIn('id', array_keys($cart))->get();

        if ($menus->count() !== count($cart) || $menus->pluck('canteen_id')->unique()->count() !== 1) {
            return redirect()->back()->with('error', 'Keranjang berisi menu yang tidak tersedia atau berasal dari toko berbeda. Silakan periksa kembali keranjangmu.');
        }

        $totalHarga = 0;
        foreach ($cart as $item) {
            $totalHarga += $item['harga'] * $item['jumlah'];
        }

        DB::transaction(function () use ($request, $cart, $totalHarga) {
            // 1. Simpan Header Pesanan
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_harga' => $totalHarga,
                'lokasi_pengantaran' => $request->lokasi_pengantaran,
                'catatan' => $request->catatan,
                'status' => 'pending',
            ]);

            // 2. Simpan Detail Pesanan & Potong Stok
            foreach ($cart as $menuId => $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'menu_id' => $menuId,
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['harga'] * $item['jumlah'],
                ]);

                // Decrement stok menu
                Menu::where('id', $menuId)->decrement('stok', $item['jumlah']);
            }

            // 3. Kosongkan Keranjang
            session()->forget(['cart', 'cart_canteen_id', 'cart_canteen_name']);
        });

        return redirect()->route('mahasiswa.katalog.index')->with('success', 'Pesanan berhasil dibuat! Petugas kantin akan segera mengantarkan ke lokasimu.');
    }
}