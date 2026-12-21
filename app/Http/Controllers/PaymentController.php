<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function index($orderId)
    {
        $order = Order::findOrFail($orderId);
        return view('payment.index', compact('order'));
    }
    

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required',
            'proof_of_payment' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $order = Order::findOrFail($request->order_id);

        // Simpan file bukti pembayaran
        $proofPath = $request->file('proof_of_payment')->store('proofs', 'public');

        // Buat pembayaran
        Payment::create([
            'order_id' => $order->id,
            'payment_method' => $request->payment_method,
            'proof_of_payment' => $proofPath,
            'status' => 'pending',
        ]);

        // Update status pesanan
        $order->update(['status' => 'paid']);

        return redirect()->route('admin.orders.index')->with('success', 'Payment submitted successfully!');
    }
}

