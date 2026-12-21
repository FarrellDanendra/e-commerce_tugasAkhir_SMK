<div class="container">
    <a class="navbar-brand" href="{{ route('dashboard.index') }}">Furniture <span>store</span></a>
    <div class="order-lg-last btn-group">
        <a href="{{ route('cart.index') }}" class="btn-cart dropdown-toggle dropdown-toggle-split"
            aria-haspopup="true" aria-expanded="false">
            <span class="flaticon-shopping-bag"></span>
            <div class="d-flex justify-content-center align-items-center">
                <small>{{ $cartCount }}</small>
            </div>
        </a>
    </div>
    

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
        aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="oi oi-menu"></span> Menu
    </button>

    <div class="collapse navbar-collapse" id="ftco-nav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item active"><a href="{{ route('dashboard.index') }}" class="nav-link">Home</a></li>
            <li class="nav-item dropdown active">
                <a class="nav-link dropdown-toggle" href="#" id="dropdown04" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">Products</a>
                    <div class="dropdown-menu" aria-labelledby="dropdown04">
                        <a class="dropdown-item" href="{{ route('user.category.index') }}">Products</a>
                        @auth
                            <a class="dropdown-item" href="{{ route('user.orders') }}">Confirmation</a>
                        @else
                            <a class="dropdown-item" href="{{ route('login') }}">Confirmation</a>
                        @endauth
                    </div>                    
            </li>
            @if (Auth::check() && Auth::user()->email === 'admin@gmail.com')
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin Panel</a>
                    </li>
                @endif
        </ul>
    </div>
</div>