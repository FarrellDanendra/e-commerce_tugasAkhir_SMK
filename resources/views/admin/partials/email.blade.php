<div class="row">
    <div class="col-md-6 d-flex align-items-center">
        <p class="mb-0 phone pl-md-2">
            @auth
                <a href="{{ route('profile.edit') }}" class="mr-2">
                    <span class="fa fa-phone mr-1"></span> {{ Auth::user()->nomor_telepon ?? '+00 1234 567' }}
                </a>
                <a href="{{ route('profile.edit') }}">
                    <span class="fa fa-paper-plane mr-1"></span> {{ Auth::user()->email }}
                </a>
            @endauth
        </p>
    </div>
    <div class="col-md-6 d-flex align-items-center justify-content-md-end">
        @auth
            <div class="d-flex align-items-center">
                <a href="{{ route('profile.edit') }}" class="mr-3 text-secondary" style="color: #bbb;">
                    Hi, {{ Auth::user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 text-secondary"
                        style="color: #bbb; text-decoration: none;">
                        Logout
                    </button>
                </form>
            </div>
        @else
            <div class="reg">
                <p class="mb-0">
                    <a href="{{ route('register') }}" class="mr-2 text-secondary" style="color: #fff;">Daftar</a>
                    <a href="{{ route('login') }}" class="text-secondary" style="color: #fff;">Masuk</a>
                </p>
            </div>
        @endauth
    </div>
</div>
