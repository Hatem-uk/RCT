<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title')</title>
    @include('seller.includes.head')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    @include('seller.includes.navbar')

    @include('seller.includes.sidebar')
    <div class="content-wrapper">
        @yield('content')
    </div>
    @include('seller.includes.footer')

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
@include('seller.includes.footer-script')
</body>
</html>
