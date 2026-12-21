<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Furniture Shop - Pembayaran</title>
    <link rel="icon" href="{{ asset('images/Orange_and_Gray_Tag_Cart_Virtual_Shop_Logo__3_-removebg-preview.png') }}"
        type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 400px;
            text-align: center;
        }

        h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            color: #555;
            margin-bottom: 30px;
        }

        .total {
            font-size: 22px;
            font-weight: 600;
            color: #ff5722;
            margin-bottom: 30px;
        }

        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            margin-bottom: 20px;
            cursor: pointer;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: #fff;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-bottom: 10px;
        }

        button:hover {
            background-color: #45a049;
        }

        .btn-kembali {
            background-color: #ff9800;
            color: #fff;
            text-decoration: none;
            display: inline-block;
            padding: 12px;
            width: 100%;
            text-align: center;
            font-size: 18px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .btn-kembali:hover {
            background-color: #e68900;
        }

        .footer {
            margin-top: 20px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Pembayaran</h2>
        <p>Silakan upload bukti pembayaran Anda untuk melanjutkan.</p>
        <p class="total">Total: Rp{{ number_format($order->total, 0, ',', '.') }}</p>
        <p>Metode Pembayaran: <strong>{{ $order->cash->name_method ?? 'Tidak Diketahui' }} {{ $order->cash->nomor_rek }}
                A/N {{ $order->cash->atas_nama }}</strong>
        </p>
        <form action="{{ route('order.uploadBukti', $order->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="proof_of_payment" required>
            <button type="submit">Upload Bukti</button>
        </form>
        <a href="{{ route('dashboard.index') }}" class="btn-kembali">Home</a>
        <div class="footer">
            <p>&copy; 2025 Furniture Store</p>
        </div>
    </div>
</body>

</html>