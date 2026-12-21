<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show($orderId)
    {
        $order = Order::with('products')->findOrFail($orderId); // Ambil pesanan dan produk terkait
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);

        // Jika status pesanan adalah "waiting_verification", ubah ke "paid"
        if ($order->status === 'paid') {
            $order->update(['status' => 'pengiriman']);
            return redirect()->route('admin.order.index')->with('success', 'Pembayaran sukses! Status pesanan berubah menjadi PAID.');
        }

        return redirect()->route('admin.order.index')->with('error', 'Pesanan tidak dalam status yang bisa dikonfirmasi.');
    }

    public function invoice($orderId)
    {
        $order = Order::with('products')->findOrFail($orderId);
        return view('admin.orders.invoice', compact('order'));
    }

}