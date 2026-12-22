<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Tampilkan daftar antrean pesanan
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Order::with(['user', 'orderDetails.menu', 'petugas'])->latest();

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(10);

        return view('petugas.orders.index', compact('orders', 'status'));
    }

    // Update status pesanan & assign petugas pengantar
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,diantar,selesai,dibatalkan',
        ]);

        $order = Order::findOrFail($id);

        // Jika petugas mengambil/mengubah status pesanan, catat ID petugas pengantar
        $order->status = $request->status;
        $order->petugas_id = auth()->id();
        $order->save();

        return redirect()->back()->with('success', 'Status pesanan #' . $order->id . ' berhasil diperbarui menjadi ' . strtoupper($request->status));
    }
}