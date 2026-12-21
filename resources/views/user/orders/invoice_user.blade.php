<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/Orange_and_Gray_Tag_Cart_Virtual_Shop_Logo__3_-removebg-preview.png') }}" type="image/png">
    <title>Invoice #{{ $order->order_id }}</title>
    @vite('resources/css/app.css')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="p-8 bg-gray-100">
    <div class="max-w-4xl mx-auto bg-white shadow-md p-8 border border-gray-300">
        <div class="text-center no-print">
            <div class="mt-8 text-left">
                <a class="bg-orange-500 text-white px-4 py-2 rounded" href="{{ route('user.orders') }}">
                    Kembali
                </a>
            </div>
        </div>
        <div class="flex justify-between items-center mb-8">
            <div class="flex items-center">
                <img src="{{ asset('images/Orange_and_Gray_Tag_Cart_Virtual_Shop_Logo-removebg-preview.png') }}"
                    alt="Logo Toko" class="mr-4" width="100" />
                <h1 class="text-xl font-bold">Furniture Invoice</h1>
            </div>
            <div class="text-right">
                <h1 class="text-2xl font-bold">INVOICE</h1>
                <p>Invoice #: {{ $order->order_id }}</p>
                <p>Invoice date: {{ $order->created_at->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="mb-8">
            <p><strong>Bill to:</strong> {{ $order->name }}</p>
            <p><strong>Address:</strong> {{ $order->address }}</p>
            <p><strong>Phone:</strong> {{ $order->phone }}</p>
        </div>

        <table class="w-full mb-8 border-collapse">
            <thead>
                <tr class="bg-black text-white">
                    <th class="border border-gray-300 p-2">Description</th>
                    <th class="border border-gray-300 p-2">Qty</th>
                    <th class="border border-gray-300 p-2">Unit Price</th>
                    <th class="border border-gray-300 p-2">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->products as $product)
                    <tr>
                        <td class="border border-gray-300 p-2">{{ $product->name }}</td>
                        <td class="border border-gray-300 p-2 text-center">{{ $product->pivot->quantity }}</td>
                        <td class="border border-gray-300 p-2 text-right">
                            Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="border border-gray-300 p-2 text-right">
                            Rp{{ number_format($order->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mb-8">
            <div class="flex justify-end">
                <div class="w-1/2">
                    <div class="flex justify-between mb-2">
                        <span>Invoice Subtotal</span>
                        <span>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span>Tax</span>
                        <span>Rp{{ number_format($order->tax) }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span>Admin Fee</span>
                        <span>{{ number_format($order->admin_fee) }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span>Service Fee</span>
                        <span>{{ number_format($order->service_fee) }}</span>
                    </div>
                    <div class="flex justify-between font-bold">
                        <span>TOTAL</span>
                        <span>Rp{{ number_format($order->total) }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center no-print">
            <button class="bg-blue-500 text-white px-4 py-2 rounded mr-2" onclick="printInvoice()">Print</button>
            <button class="bg-green-500 text-white px-4 py-2 rounded" onclick="downloadPDF()">Download PDF</button>
            <a href="{{ route('user.orders') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Back</a>
        </div>
    </div>

    <script>
        function printInvoice() {
            window.print();
        }

        function downloadPDF() {
            const invoice = document.querySelector('.max-w-4xl');
            const noPrintElements = document.querySelectorAll('.no-print');

            // Sembunyikan elemen sebelum download
            noPrintElements.forEach(el => el.style.display = 'none');

            html2pdf(invoice, {
                margin: 10,
                filename: 'invoice-{{ $order->order_id }}.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            }).then(() => {
                // Tampilkan kembali elemen setelah download selesai
                noPrintElements.forEach(el => el.style.display = 'block');
            });
        }
    </script>

</body>

</html>
