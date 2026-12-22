<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    // Tampilkan daftar riwayat pesanan milik mahasiswa yang sedang login
    public function index()
    {
        $orders = Order::with(['orderDetails.menu', 'petugas'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('mahasiswa.pesanan.index', compact('orders'));
    }

    // Detail rincian pesanan spesifik
    public function show($id)
    {
        $order = Order::with(['orderDetails.menu', 'petugas'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('mahasiswa.pesanan.show', compact('order'));
    }
}