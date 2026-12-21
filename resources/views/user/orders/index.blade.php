<head>
    <link rel="icon" href="{{ asset('images/Orange_and_Gray_Tag_Cart_Virtual_Shop_Logo__3_-removebg-preview.png') }}"
        type="image/png">
    <title>Furniture Shop - Confirmation</title>
    @include('admin.partials.style_user')
    @include('admin.partials.script')
</head>
<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
    @include('admin.partials.nav')
</nav>
<!-- ================ start banner area ================= -->
<section class="hero-wrap hero-wrap-2" style="background-image: url('images/grey (1).png');"
    data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate mb-5 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ route('dashboard.index') }}">Home <i
                                class="fa fa-chevron-right"></i></a></p>
                <h2 class="mb-0 bread">Confirmation</h2>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row">
            @if ($orders->isEmpty())
                <div class="text-center p-5 ">
                    <h4 class="text-gray-600">Tidak ada data order</h4>
                    <a href="{{ route('cart.index') }}" class="btn btn-primary mt-3">Silahkan chekout Terlebih dahulu</a>
                </div>
            @else
                <table class="table">
                    <thead class="thead-primary">
                        <tr>
                            <th>Order ID</th>
                            <th>Tanggal Order</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $key => $order)
                            <tr class="alert" role="alert">
                                <td class="font-semibold text-gray-700">{{ $order->order_id }}</td>
                                <td class="text-gray-600">{{ $order->created_at->format('d M Y, H:i') }}</td>
                                <td class="font-bold text-green-600">Rp. {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td class="font-bold text-green-600">{{ ucfirst($order->status) }}</td>
                                <td class="font-bold text-green-600">
                                    <div class="flex justify-center space-x-2">
                                        @if ($order->proof_of_payment)
                                            <a href="{{ route('user.orders.show', $order->id) }}"
                                                class="px-4 py-2 text-orange-500 border border-orange-500 rounded-md text-xs font-medium hover:bg-orange-500 hover:text-white">
                                                Detail
                                            </a>
                                            <a href="{{ route('user.orders.invoice_user', $order->id) }}"
                                                class="px-4 py-2 text-orange-500 border border-orange-500 rounded-md text-xs font-medium hover:bg-orange-500 hover:text-white">
                                                Invoice
                                            </a>
                                        @else
                                            <a href="{{ route('order.pembayaran', $order->id) }}"
                                                class="px-4 py-2 text-orange-500 border border-orange-500 rounded-md text-xs font-medium hover:bg-orange-500 hover:text-white">
                                                Upload Bukti Pembayaran
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</section>

<!--================ Start footer Area  =================-->
@include('admin.partials.footer')
<!--================ End footer Area  =================-->

