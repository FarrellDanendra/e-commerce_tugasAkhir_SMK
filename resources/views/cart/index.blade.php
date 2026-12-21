<head>
    <link rel="icon" href="{{ asset('images/Orange_and_Gray_Tag_Cart_Virtual_Shop_Logo__3_-removebg-preview.png') }}"
    type="image/png">
    @include('admin.partials.style_user')
    <title>Furniture Shop - Keranjang</title>
    
    <link rel="stylesheet" href="css/style.css">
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
                <p class="breadcrumbs mb-0"><span class="mr-2"><a href="index.html">Home <i
                                class="fa fa-chevron-right"></i></a></span> <span>Cart <i
                            class="fa fa-chevron-right"></i></span></p>
                <h2 class="mb-0 bread">My Cart</h2>
            </div>
        </div>
    </div>
</section>
<!-- ================ end banner area ================= -->
<!--================End Cart Area =================-->
<section class="ftco-section">
    <div class="container">
        <div class="row">
                @if ($cartItems->isEmpty())
                <div class="text-center p-5">
                    <h4 class="text-center-600">Keranjang Anda kosong.</h4>
                    <a href="{{ route('user.category.index') }}" class="btn btn-primary mt-3">Belanja Sekarang</a>
                </div>
                @else
                    <!-- Menampilkan Pesan Error jika ada -->
                    @if (session('error'))
                        <div id="errorMessage" class="alert alert-danger fade-message">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Menampilkan Pesan Sukses jika ada -->
                    @if (session('success'))
                        <div id="successMessage" class="alert alert-success fade-message">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="table">
                        <thead class="thead-primary">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cartItems as $item)
                                <tr class="alert" role="alert">
                                    <td>
                                        <div class="media">
                                            <div class="d-flex">
                                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                                    alt="{{ $item->product->name }}"
                                                    style="width: 100px; height: auto;">
                                            </div>
                                            <div class="media-body">
                                                <p>{{ $item->product->name }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp{{ number_format($item->product->price, 0, ',', '.') }}</td>
                                    <td class="quantity">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                            class="d-flex">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}"
                                                min="1" class="form-control mr-2" style="width: 80px;">
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </form>
                                    </td>
                                    <td>Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
        </div>
        @if (!$cartItems->isEmpty())
            <div class="row justify-content-end">
                <div class="col col-lg-5 col-md-6 mt-5 cart-wrap ftco-animate">
                    <p class="text-center">
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary py-3 px-4">Proceed to
                            Checkout</a>
                    </p>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Script untuk menghilangkan notifikasi dengan transisi fade-out -->
<script>
    window.onload = function () {
        // Delay for fade out transition
        setTimeout(function () {
            var errorMessage = document.getElementById('errorMessage');
            var successMessage = document.getElementById('successMessage');
            if (errorMessage) {
                errorMessage.classList.add('fade-out');
            }
            if (successMessage) {
                successMessage.classList.add('fade-out');
            }
        }, 3000); // Menunggu selama 3 detik

        // Menghapus pesan setelah transisi selesai
        setTimeout(function () {
            var errorMessage = document.getElementById('errorMessage');
            var successMessage = document.getElementById('successMessage');
            if (errorMessage) errorMessage.style.display = 'none';
            if (successMessage) successMessage.style.display = 'none';
        }, 3500); // 3500ms = 3.5 detik
    };
</script>

<!-- Menambahkan CSS untuk efek transisi -->
<style>
    /* Menambahkan efek transisi untuk fade-out */
    .fade-message {
        opacity: 1;
        transition: opacity 0.5s ease-out;
    }

    .fade-out {
        opacity: 0;
    }
</style>


<!--================ Start footer Area  =================-->
@include('admin.partials.footer')
<!--================ End footer Area  =================-->
@include('admin.partials.script')
