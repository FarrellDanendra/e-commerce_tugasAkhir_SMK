<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        // Pastikan user harus login
        $this->middleware('auth');
    }

    public function add(Request $request, $productId)
    {
        // Cari produk berdasarkan ID
        $product = Product::findOrFail($productId);

        // Cek apakah stok mencukupi
        if ($product->stock <= 0) {
            return redirect()->route('product.show', $product->id)->with('error', 'Stok produk tidak mencukupi.');
        }

        // Tambahkan produk ke keranjang
        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {
            // Jika produk sudah ada di keranjang, tambahkan kuantitas
            if ($cart->quantity < $product->stock) {
                $cart->quantity += 1;
                $cart->save();
            } else {
                return redirect()->route('product.show', $product->id)->with('error', 'Stok produk tidak mencukupi.');
            }
        } else {
            // Jika produk belum ada di keranjang, buat baru
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }


    // tambahan kamis 23 januari 2025
    public function index()
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
        return view('cart.index', compact('cartItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::updateOrCreate(
            ['user_id' => auth()->id(), 'product_id' => $request->product_id],
            ['quantity' => $request->quantity]
        );

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function destroy($id)
    {
        $cart = Cart::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $cart->delete();

        return redirect()->route('cart.index')->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::findOrFail($id);
        $product = $cartItem->product; // Ambil data produk yang terkait

        // Pastikan produk di keranjang milik user yang sedang login
        if ($cartItem->user_id != auth()->id()) {
            return redirect()->route('cart.index')->with('error', 'Tidak diizinkan.');
        }

        // Cek apakah quantity yang diminta lebih besar dari stok produk
        if ($request->quantity > $product->stock) {
            return redirect()->route('cart.index')->with('error', 'Maaf, quantity yang diminta melebihi stok yang tersedia.');
        }

        // Perbarui quantity
        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return redirect()->route('cart.index')->with('success', 'Jumlah produk berhasil diperbarui.');
    }


}
