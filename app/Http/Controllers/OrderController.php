<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Cash;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $cashes = Cash::all(); // Ambil metode pembayaran dari database
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        return view('checkout.index', compact('cartItems', 'cashes'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'cash_id' => 'required|exists:cashes,id',
        ]);

        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        $subtotal = $cartItems->sum(fn($cart) => $cart->product->price * $cart->quantity);

        // Hitung biaya tambahan
        $adminFee = $subtotal * 0.05;
        $serviceFee = $subtotal * 0.05;
        $tax = $subtotal * 0.12;
        $total = $subtotal + $adminFee + $serviceFee + $tax;

        // Simpan order ke database
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_id' => 'ORD-' . time(),
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'subtotal' => $subtotal,
            'admin_fee' => $adminFee,
            'service_fee' => $serviceFee,
            'tax' => $tax,
            'total' => $total,
            'cash_id' => $request->cash_id,
            'status' => 'pending',
        ]);

        // Simpan produk ke tabel pivot order_product dan kurangi stok
        foreach ($cartItems as $cart) {
            $product = $cart->product;

            if ($product->stock >= $cart->quantity) {
                // Kurangi stok
                $product->stock -= $cart->quantity;
                $product->save(); // Simpan perubahan stok

                // Simpan ke order_product
                $order->products()->attach($cart->product_id, ['quantity' => $cart->quantity]);

                // Hapus dari keranjang
                $cart->delete();
            } else {
                return redirect()->back()->with('error', 'Stok produk ' . $product->name . ' tidak mencukupi.');
            }
        }

        return redirect()->route('order.pembayaran', $order->id)->with('success', 'Pesanan berhasil dibuat.');
    }

    public function pembayaran($orderId)
    {
        $order = Order::with('cash')->findOrFail($orderId);
        $order = Order::findOrFail($orderId);
        return view('checkout.pembayaran', compact('order'));
    }

    public function uploadBukti(Request $request, $orderId)
    {
        $request->validate([
            'proof_of_payment' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $order = Order::findOrFail($orderId);
        $filePath = $request->file('proof_of_payment')->store('proofs', 'public');

        $order->update([
            'proof_of_payment' => $filePath,
            'status' => 'paid',
        ]);

        return redirect()->route('user.orders', $order->id)->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    public function show($orderId)
    {
        // Ambil order berdasarkan ID
        $order = Order::with('products')->findOrFail($orderId);

        // Cek apakah user yang login adalah pemilik order
        if ($order->user_id != auth()->id()) {
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Ambil semua metode pembayaran yang tersedia
        $cashes = Cash::all();

        // Tampilkan halaman pembayaran dengan order dan metode pembayaran
        return view('user.orders.show', compact('order', 'cashes'));
    }

    // public function storePayment(Request $request, $orderId)
    // {
    //     $request->validate([
    //         'payment_method' => 'required|exists:cashes,id',
    //     ]);

    //     // Ambil order berdasarkan ID
    //     $order = Order::findOrFail($orderId);

    //     // Cek apakah user yang login adalah pemilik order
    //     if ($order->user_id != auth()->id()) {
    //         return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
    //     }

    //     // Update status order dan metode pembayaran
    //     $order->update([
    //         'cash_id' => $request->payment_method,
    //         'status' => 'pending_payment', // Status order bisa disesuaikan
    //     ]);

    //     return redirect()->route('order.pembayaran', $orderId)->with('success', 'Metode pembayaran berhasil dipilih.');
    // }

    public function userOrders()
    {
        $orders = Order::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return view('user.orders.index', compact('orders'));
    }

    public function invoice($orderId)
    {
        $order = Order::with('products')->findOrFail($orderId);

        if ($order->user_id != auth()->id()) {
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        return view('user.orders.invoice_user', compact('order'));
    }


}
