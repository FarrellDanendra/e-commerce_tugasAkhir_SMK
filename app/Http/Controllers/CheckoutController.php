<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Cash;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;


class CheckoutController extends Controller
{
    public function index()
    {
        // Ambil semua metode pembayaran dari database
        $cashes = Cash::all();

        // Ambil data keranjang pengguna beserta produk dan kategori
        $cartItems = Cart::where('user_id', auth()->id())
            ->with(['product.kategori']) // Pastikan relasi kategori dimuat
            ->get();

        return view('checkout.index', compact('cartItems', 'cashes'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'cash_id' => 'required|exists:cashes,id',
        ]);

        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
        $subtotal = $cartItems->sum(fn($cart) => $cart->product->price * $cart->quantity);
        $adminFee = $subtotal * 0.05;
        $serviceFee = $subtotal * 0.05;
        $tax = $subtotal * 0.12;
        $total = $subtotal + $adminFee + $serviceFee + $tax;

        $order = Order::create([
            'user_id' => auth()->id(),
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
        ]);

        foreach ($cartItems as $cart) {
            $product = Product::find($cart->product_id); // Ambil produk langsung dari database

            if ($product && $product->stock >= $cart->quantity) {
                $product->stock -= $cart->quantity; // Kurangi stok
                $product->save(); // Simpan perubahan

                // Simpan produk ke order
                $order->products()->attach($cart->product_id, ['quantity' => $cart->quantity]);

                // Hapus dari keranjang
                $cart->delete();
            } else {
                return redirect()->back()->with('error', 'Stok produk ' . $cart->product->name . ' tidak cukup.');
            }
        }


        return redirect()->route('order.index')->with('success', 'Pesanan berhasil dibuat.');
    }


    public function pembayaran(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'proof_of_payment' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $order = Order::find($request->order_id);

        // Simpan bukti pembayaran
        if ($request->hasFile('proof_of_payment')) {
            $path = $request->file('proof_of_payment')->store('proofs');
            $order->proof_of_payment = $path;
            $order->status = 'waiting_confirmation'; // Status menunggu konfirmasi
            $order->save();
        }

        return redirect()->route('order.index')->with('success', 'Bukti pembayaran berhasil dikirim.');
    }

    public function prosesPembayaran(Request $request, Order $order)
    {
        $request->validate([
            'proof_of_payment' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Simpan bukti pembayaran
        if ($request->hasFile('proof_of_payment')) {
            $path = $request->file('proof_of_payment')->store('proofs', 'public');
            $order->update([
                'proof_of_payment' => $path,
                'status' => 'waiting_confirmation', // Status pesanan menunggu konfirmasi admin
            ]);
        }

        return redirect()->route('order.index')->with('success', 'Bukti pembayaran berhasil diunggah.');
    }
}