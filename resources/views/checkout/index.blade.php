<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    @vite('resources/css/app.css')
    <title>
        Furniture Shop - Checkout
    </title>
    <link rel="icon" href="{{ asset('images/Orange_and_Gray_Tag_Cart_Virtual_Shop_Logo__3_-removebg-preview.png') }}"
        type="image/png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="max-w-7xl mx-auto p-4">
        <div class="flex flex-col lg:flex-row">
            <div class="w-full lg:w-2/3 bg-white p-8 rounded-lg shadow-md">
                <form action="{{ route('checkout.store') }}" method="POST" class="billing-form">
                    @csrf
                    <h2 class="text-xl font-semibold mb-4">Shipping address</h2>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2" for="cash_id">Metode Pembayaran</label>
                        <select class="w-full border border-gray-300 p-2 rounded-lg" id="cash_id" name="cash_id" required>
                            <option value="">Pilih Metode Pembayaran</option>
                            @foreach ($cashes as $cash)
                                <option value="{{ $cash->id }}">{{ $cash->name_method }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex space-x-4 mb-4">
                        <div class="w-1/2">
                            <label class="block text-gray-700 mb-2" for="name">Atas Nama</label>
                            <input type="text" class="w-full border border-gray-300 p-2 rounded-lg"
                                name="name" id="name" value="{{ old('name', auth()->user()->name) }}" required>
                        </div>
                        <div class="w-1/2">
                            <label class="block text-gray-700 mb-2" for="phone">Nomor Telepon</label>
                            <input type="text" id="phone" name="phone"
                                class="w-full border border-gray-300 p-2 rounded-lg"
                                value="{{ old('nomor_telepon', auth()->user()->nomor_telepon) }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2" for="address">Alamat Tujuan</label>
                        <textarea class="w-full border border-gray-300 p-2 rounded-lg" id="address" name="address" rows="3" required>{{ old('alamat', auth()->user()->alamat) }}</textarea>
                    </div>

                    <button class="bg-blue-500 text-white px-4 py-2 rounded-lg w-full">Checkout</button>
                </form>
                
                <div class="text-center mt-4">
                    <a class="text-blue-500" href="{{ route('cart.index') }}">Return to cart</a>
                </div>
            </div>

            <div class="w-full lg:w-1/3 bg-white p-8 rounded-lg shadow-md mt-8 lg:mt-0 lg:ml-8">
                @foreach ($cartItems as $item)
                    <div class="flex items-center mb-8">
                        <img alt="{{ $item->product->name }}" class="w-16 h-16 rounded-lg mr-4"
                            src="{{ asset('storage/' . $item->product->image) }}" />
                        <div>
                            <h3 class="text-gray-700">{{ $item->product->name }} ({{ $item->quantity }})</h3>
                            <p class="text-gray-500">{{ $item->product->kategori->name ?? 'Tidak ada kategori' }}</p>
                        </div>
                        <div class="ml-auto text-gray-700">
                            Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                @php
                    $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
                    $adminFee = $subtotal * 0.05;
                    $serviceFee = $subtotal * 0.05;
                    $tax = $subtotal * 0.12;
                    $total = $subtotal + $adminFee + $serviceFee + $tax;
                @endphp

                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-700">Subtotal</span>
                    <span class="text-gray-700">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-700">Pajak (12%)</span>
                    <span class="text-gray-700">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-700">Biaya Admin (5%)</span>
                    <span class="text-gray-700">Rp {{ number_format($adminFee, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-700">Biaya Pelayanan (5%)</span>
                    <span class="text-gray-700">Rp {{ number_format($serviceFee, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center mb-8">
                    <span class="text-xl font-semibold text-gray-700">Total</span>
                    <span class="text-xl font-semibold text-gray-700">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</body>


</html>
