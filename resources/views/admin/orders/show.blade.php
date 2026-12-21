<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Detail Order - {{ $order->order_id }}
    </title>
    <link rel="icon" href="{{ asset('images/Orange_and_Gray_Tag_Cart_Virtual_Shop_Logo__3_-removebg-preview.png') }}" type="image/png">
    @vite('resources/css/app.css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
</head>

<body class="bg-blue-100 p-4">
    <div class="bg-white border border-gray-300 p-4 max-w-4xl mx-auto">
        <div class="flex">
            <div class="mb-6 text-center w-full">
                <h1 class="text-2xl font-bold">
                    Terima Kasih atas Pembelian Anda!
                </h1>
                <p>
                    Pesanan Anda sedang diproses.
                    <br />
                    Jika ada pertanyaan, silakan hubungi kami.
                </p>
                <hr class="mt-4 border-gray-300" />
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <p>
                    <strong>
                        Order Id :
                    </strong>
                    {{ $order->order_id }}
                </p>
                <p>
                    <strong>
                        Metode Pembayaran :
                    </strong>
                    {{ $order->cash->name_method }}
                </p>
                <p>
                    <strong>
                        Status Pembayaran :
                    </strong>
                    {{ ucfirst($order->status) }}
                </p>
                <p>
                    <strong>
                        Tanggal :
                    </strong>
                    {{ $order->created_at->format('d M Y, H:i') }}
                </p>
            </div>
            <div class="text-right">
                <p>
                    <strong>
                        Atas Nama :
                    </strong>
                    {{ $order->name }}
                </p>
                <p>
                    <strong>
                        Nomor :
                    </strong>
                    {{ $order->phone }}
                </p>
                <p>
                    <strong>
                        Alamat :
                    </strong>
                    {{ $order->address }}
                </p>
            </div>
        </div>
        <table class="w-full mt-4 border-collapse border border-gray-300 text-sm">
            <thead>
                <tr class="border border-gray-300">
                    <th class="border border-gray-300 p-2">
                        Product
                    </th>
                    <th class="border border-gray-300 p-2">
                        Quantity
                    </th>
                    <th class="border border-gray-300 p-2">
                        Harga Satuan
                    </th>
                    <th class="border border-gray-300 p-2">
                        Total
                    </th>
                    <th class="border border-gray-300 p-2">
                        Bukti Pembayaran
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->products as $product)
                    <tr class="border border-gray-300">
                        <td class="border border-gray-300 p-2">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="w-16 h-16 object-cover rounded" style="width: 100px; height: auto;">
                            {{ $product->name }}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{ $product->pivot->quantity }}
                        </td>
                        <td class="border border-gray-300 p-2">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </td>
                        <td class="border border-gray-300 p-2">
                            Rp{{ number_format($product->pivot->quantity * $product->price, 0, ',', '.') }}
                        </td>
                        <td class="border border-gray-300 p-2">
                            @if (!$order->proof_of_payment)
                                <div class="mt-6">
                                    <h3 class="text-lg font-semibold">Upload Bukti Pembayaran</h3>
                                    <form action="{{ route('user.orders.uploadBukti', $order->id) }}" method="POST"
                                        enctype="multipart/form-data" class="mt-3">
                                        @csrf
                                        <input type="file" name="proof_of_payment" class="border p-2 rounded w-full"
                                            required>
                                        <button type="submit"
                                            class="bg-blue-500 text-white px-4 py-2 mt-2 rounded">Upload</button>
                                    </form>
                                </div>
                            @else
                                <p class="mt-4 text-green-600 font-semibold">Bukti pembayaran sudah diunggah.</p>
                                <a href="{{ asset('storage/' . $order->proof_of_payment) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $order->proof_of_payment) }}" alt="Bukti Pembayaran"
                                        class="mt-2 w-64 border cursor-pointer" style="width: 100px; height: auto;">
                                </a>
                            @endif
                        </td>
                    </tr>
            </tbody>
            @endforeach
        </table>
        <div class="mt-4 text-sm">
            <p>
                Keterangan biaya :
            </p>
            <div class="flex justify-between mt-2">
                <div>
                    <p>
                        Subtotal :
                        <span class="font-semibold">
                            Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                        </span>
                    </p>
                    <p>
                        Biaya Admin:
                        <span class="font-semibold">
                            Rp{{ number_format($order->admin_fee, 0, ',', '.') }}
                        </span>
                    </p>
                    <p>
                        Biaya Pelayanan:
                        <span class="font-semibold">
                            Rp{{ number_format($order->service_fee, 0, ',', '.') }}
                        </span>
                    </p>
                    <p>
                        Pajak:
                        <span class="font-semibold">
                            Rp{{ number_format($order->tax, 0, ',', '.') }}
                        </span>
                    </p>
                    <p>
                        Total:
                        <span class="font-semibold">
                            Rp{{ number_format($order->total, 0, ',', '.') }}
                        </span>
                    </p>
                </div>
            </div>
            <div class="mt-8 text-center">
                <a class="bg-orange-500 text-white px-4 py-2 rounded w-full inline-block"
                    href="{{ route('admin.order.index') }}">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</body>

</html>
