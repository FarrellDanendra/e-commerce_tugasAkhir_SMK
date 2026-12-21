@include('admin.partials.style_user')
<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
    @include('admin.partials.nav')
</nav>
<title>Furniture Shop - Product</title>
<!-- ================ start banner area ================= -->
<section class="hero-wrap hero-wrap-2" style="background-image: url('images/grey (1).png');"
    data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate mb-5 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a href="{{ route('dashboard.index') }}">Home</a></p>
                <h2 class="mb-0 bread">Products</h2>
            </div>
        </div>
    </div>
</section>
<!-- ================ end banner area ================= -->

<section class="ftco-section">
    <div class="container">
        <div class="row">
            <!-- Sidebar Categories -->
            <div class="col-md-3">
                <div class="sidebar-box ftco-animate">
                    <div class="categories">
                        <h3>Product Types</h3>
                        <ul class="p-0">
                            <li class="common-filter">
                                <form action="{{ route('user.category.index') }}" method="GET">
                                    <ul>
                                        @foreach ($categories as $category)
                                            <li class="filter-list">
                                                <input class="pixel-radio" type="radio"
                                                    id="category-{{ $category->id }}" name="kategori_id"
                                                    value="{{ $category->id }}"
                                                    {{ request('kategori_id') == $category->id ? 'checked' : '' }}
                                                    onchange="this.form.submit()">
                                                <label for="category-{{ $category->id }}">{{ $category->name }}</label>
                                            </li>
                                        @endforeach
                                    </ul>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Product List -->
            <div class="col-md-9">
                <!-- Form Pencarian -->
                <form action="{{ route('user.category.index') }}" method="GET" class="mb-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari produk..."
                        value="{{ request('search') }}">
                </form>

                <div class="row" id="product-list">
                    @forelse ($products as $product)
                    <a href="{{ route('user.products.show', $product->id) }}">
                        <div class="col-md-4 d-flex">
                            <div class="product ftco-animate">
                                <div class="img d-flex align-items-center justify-content-center"
                                    style="background-image: url('{{ $product->image ? asset('storage/' . $product->image) : asset('img/default-product.png') }}');">
                                </div>
                                <div class="text text-center">
                                    <!-- Label Sale Jika Ada Diskon -->
                                    @if ($product->sale_price)
                                        <span class="sale">Sale</span>
                                    @endif
                                    <span
                                        class="category">{{ $product->kategori ? $product->kategori->name : 'Tidak Ada Kategori' }}</span>
                                    <h4 class="card-product__title product-name" title="{{ $product->name }}">
                                        <a href="{{ route('user.products.show', $product->id) }}"
                                            class="truncate-text">
                                            {{ $product->name }}
                                        </a>
                                    </h4>
                                    <p class="mb-0">
                                        @if ($product->sale_price)
                                            <span
                                                class="price price-sale">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                                            <span
                                                class="price">Rp{{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                        @else
                                            <span
                                                class="price">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        @empty
                            <p class="text-center w-100">Tidak ada produk yang tersedia untuk kategori yang dipilih.</p>
                        @endforelse
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!--================ Start footer Area  =================-->
@include('admin.partials.footer')
<!--================ End footer Area  =================-->
@include('admin.partials.script')
