<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Furniture Shop - Home</title>
    @include('admin.partials.style_user')
</head>

<body>

    <div class="wrap">
        <div class="container">
            @include('admin.partials.email')
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        @include('admin.partials.nav')
    </nav>
    <!-- END nav -->

    <div class="hero-wrap" style="background-image: url('images/1.jpg');" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            @include('admin.partials.intro')
        </div>
    </div>
    <section class="ftco-section ftco-no-pb">
        <div class="container">
            @include('admin.partials.deskripsi')
        </div>
    </section>

    <section class="ftco-section">
        @include('user.products.index')
    </section>


    @include('admin.partials.footer')


    <!-- loader -->
    <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4"
                stroke="#eeeeee" />
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4"
                stroke-miterlimit="10" stroke="#F96D00" />
        </svg></div>


    @include('admin.partials.script')
</body>

</html>
