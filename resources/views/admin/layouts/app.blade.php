<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Admin Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="{{ asset('/img/kaiadmin/favicon.icon') }}" type="image/x-icon" />

    <!-- Fonts and icons -->
    @include('admin.layouts.style')
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        @include('admin.layouts.sidebar')
        <!-- End Sidebar -->

        <div class="main-panel">
            <div class="main-header">
                @include('admin.layouts.header')
            </div>

            <div class="container">
                @yield('content')
            </div>


        </div>
        @include('admin.layouts.script_admin')
</body>

</html>
