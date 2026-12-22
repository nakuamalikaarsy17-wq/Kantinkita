<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Halaman Admin menerima pesanan
    public function index()
    {
        $orders = Order::with(['user', 'orderDetails.menu'])->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // Admin mengatur estimasi tiba dan status
    public function updateEstimasi(Request $request, $id)
    {
        $request->validate([
            'estimasi_waktu' => 'required|string|max:255',
            'status' => 'required|string'
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'estimasi_waktu' => $request->estimasi_waktu,
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Estimasi tiba dan status pesanan berhasil diatur!');
    }
}