<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="{{ route('admin.dashboard') }}" class="logo">
                <img src="{{ asset('images/Pink_And_Brown_Cute_Cake_Shop_Banner-removebg-preview.png') }}"
                    alt="navbar brand" class="navbar-brand" height="80" />
            </a>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.order.index') }}">
                        <i class="fas fa-pen-square"></i>
                        <p>kelola Pesanan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#tables">
                        <i class="bi bi-basket"></i>
                        <p>Kelola Toko</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="tables">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="{{ route('admin.kategori.index') }}">
                                    <span class="sub-item">Kategori</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.products.index') }}">
                                    <span class="sub-item">Produk</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.cash.index') }}">
                                    <span class="sub-item">Metode Pembayaran</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.customer.index') }}">
                        <i class="fas fa-users"></i>
                        <p>Kelola Pelanggan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.index') }}">
                        <i class="bi bi-shop"></i>
                        <p>Kembali ke toko</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
