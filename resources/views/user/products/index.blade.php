<div class="container">
    <div class="row justify-content-center pb-5">
        <div class="col-md-7 heading-section text-center ftco-animate">
            <span class="subheading">Our Delightful Offerings</span>
            <h2>Tastefully Yours</h2>
        </div>
    </div>

    <div class="row">
        @forelse ($products as $product)
        <a href="{{ route('user.products.show', $product->id) }}">
            <div class="col-md-3 d-flex">
                <div class="product ftco-animate">
                    <div class="img d-flex align-items-center justify-content-center"
                        style="background-image: url('{{ $product->image ? asset('storage/' . $product->image) : asset('img/default-product.png') }}');">
                    </div>
                    <div class="text text-center">
                        <span
                            class="category">{{ $product->kategori ? $product->kategori->name : 'Tidak Ada Kategori' }}</span>
                        <!-- Menampilkan nama produk dengan pembatas panjang teks -->
                        <h4 class="card-product__title product-name" title="{{ $product->name }}">
                            <a href="{{ route('user.products.show', $product->id) }}" class="truncate-text">
                                {{ $product->name }}
                            </a>
                        </h4>                        
                        <p class="mb-0"><span
                                class="price">Rp{{ number_format($product->price, 0, ',', '.') }}</span></p>
                    </div>
                </div>
            </div>
        </a>
        @empty
            <div class="col-12 text-center">
                <p>Belum ada produk yang tersedia.</p>
            </div>
        @endforelse
    </div>

    <div class="row justify-content-center">
        <div class="col-md-4">
            <a href="{{ route('user.category.index') }}" class="btn btn-primary d-block">
                View All Products <span class="fa fa-long-arrow-right"></span>
            </a>
        </div>
    </div>
</div>

{{-- Tambahkan script jika dibutuhkan --}}
@include('admin.partials.script')
