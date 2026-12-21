<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Product - {{ $product->name }}</title>
    @vite('resources/css/app.css')
    <link rel="icon" href="{{ asset('images/Orange_and_Gray_Tag_Cart_Virtual_Shop_Logo__3_-removebg-preview.png') }}" type="image/png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }

        .breadcrumb {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="bg-white text-gray-800">
    <div class="container mx-auto p-4">
        <nav class="text-sm text-gray-500 mb-4 breadcumb">
            <a class="hover:text-gray-700" href="{{ route('dashboard.index') }}">
                Home
            </a>
            &gt;
            <a class="hover:text-gray-700" href="{{ route('user.category.index') }}">
                Product
            </a>
            &gt;
            <span class="text-gray-700">
                {{ $product->name }}
            </span>
        </nav>
        <div class="flex flex-col lg:flex-row">
            <div class="lg:w-1/2">
                <div class="relative">
                    <span class="absolute top-0 left-0 bg-red-500 text-white text-xs font-bold px-2 py-1">
                        -10%
                    </span>
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('img/default-product.png') }}"
                        alt="{{ $product->name }}" width="600" />
                </div>
            </div>
            <div class="lg:w-1/2 lg:pl-8 mt-8 lg:mt-0">
                <h1 class="text-2xl font-bold">
                    {{ $product->name }}
                </h1>
                @php
                    $rating = $product->comments->avg('rating') ?? 0;
                @endphp

                <div class="flex items-center mt-2">
                    <div class="flex items-center text-yellow-500">
                        @for ($i = 1; $i <= 5; $i++)
                            <i
                                class="fas {{ $i <= $rating ? 'fa-star' : ($i - $rating < 1 ? 'fa-star-half-alt' : 'fa-star text-gray-400') }}"></i>
                        @endfor
                    </div>
                    <span class="ml-2 text-sm text-gray-500">({{ $product->comments->count() }} customer reviews)</span>
                </div>

                <div class="flex items-center mt-4">
                    @if ($product->stock <= 0)
                        <p style="color: red;">Maaf, produk ini telah habis dan tidak bisa ditambahkan ke keranjang.
                        </p>
                    @else
                        <span class="ml-4 text-green-500">
                            Availability: {{ $product->stock }} in stock
                        </span>
                </div>
                <h5 class="mt-4 text-gray-500">
                    {{ $product->description }}</h5>
                <div class="mt-4">
                    <span class="text-3xl font-bold text-gray-900">
                        Rp. {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                </div>
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="mt-6 w-full bg-orange-500 text-white text-lg font-bold py-2 rounded-md hover:bg-yellow-600">
                        Add to cart
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</body>

</html>
<section class="product_description_area">
    <div class="container">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <h4>Reviews</h4>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="review" role="tabpanel" aria-labelledby="review-tab">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="review_list">
                            @forelse ($product->comments as $comment)
                                <div class="review_item">
                                    <div class="media">
                                        <div class="media-body">
                                            <h5>{{ $comment->user->name }}</h5>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i
                                                    class="fa {{ $i <= $comment->rating ? 'fa-star text-yellow-400' : 'fa-star-o text-gray-400' }}"></i>
                                            @endfor
                                            <p>{{ $comment->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <p>{{ $comment->message }}</p>
                                    @if ($comment->media)
                                        <div>
                                            @php
                                                $mediaPath = asset('storage/' . $comment->media);
                                                $extension = pathinfo($comment->media, PATHINFO_EXTENSION);
                                            @endphp

                                            @if (in_array($extension, ['jpg', 'png', 'jpeg']))
                                                <a href="{{ $mediaPath }}" target="_blank">
                                                    <img src="{{ $mediaPath }}" alt="Review Media" class="img-fluid mb-3"
                                                        style="max-width: 25%">
                                                </a>
                                            @elseif (in_array($extension, ['mp4', 'avi']))
                                                <a href="{{ $mediaPath }}" target="_blank">
                                                    <video controls style="max-width: 50%; height: auto;">
                                                        <source src="{{ $mediaPath }}" type="video/mp4">
                                                    </video>
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <p>No reviews yet.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="review_box">
                            <h4>Add a Review</h4>
                            <form action="{{ route('user.products.comments.store', $product->id) }}" method="POST"
                                enctype="multipart/form-data" class="form-contact form-review mt-3">
                                @csrf
                                <div class="form-group">
                                    <p>Beri bintang:</p>
                                    <select name="rating" class="form-control">
                                        <option value="">Pilih Rating</option>
                                        @for ($i = 1; $i <= 5; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group">
                                    <input class="form-control" name="message" id="message" type="text"
                                        placeholder="Tambahkan Komentar">
                                </div>
                                <div class="form-group">
                                    <label for="media">Upload Image/Video:</label>
                                    <input type="file" name="media" id="media" class="form-control-file">
                                </div>
                                <div class="form-group text-center text-md-right mt-3">
                                    <button type="submit"
                                        class="bg-orange-600 hover:bg-orange-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition">
                                        Submit Now
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@include('admin.partials.footer')
@include('admin.partials.script')
@include('admin.partials.style_user')
