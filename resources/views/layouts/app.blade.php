 @php use Illuminate\Support\Facades\Request; @endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RCT </title>
    <link rel="icon" type="image/x-icon" href="/assets/l.png">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet"
          href="{{ asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    <!-- iCheck -->
    <link href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{ asset('plugins/jqvmap/jqvmap.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset('plugins/daterangepicker/daterangepicker.css') }}">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('plugins/summernote/summernote-bs4.min.css') }}">

    @livewireStyles
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<!-- Navbar -->
<nav
    class="main-header navbar navbar-expand navbar-white navbar-light {{ Request::routeIs('login') || Request::routeIs('register') ? 'd-none' : '' }}">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                    class="fas fa-bars"></i></a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Language Switch -->
        <li class="nav-item d-flex align-items-center mr-3">
            <a href="{{ url('lang/ar') }}" class="btn btn-sm btn-outline-primary mr-2" style="border-radius: 20px;">
                🇸🇦 العربية
            </a>
            <a href="{{ url('lang/en') }}" class="btn btn-sm btn-outline-dark" style="border-radius: 20px;">
                🇬🇧 English
            </a>
        </li>

        <!-- Fullscreen -->
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
    </ul>
</nav>
<!-- /.navbar -->

<!-- Main Sidebar Container -->
<aside
    class="main-sidebar sidebar-dark-primary elevation-4 localization-menu {{ Request::routeIs('login') || Request::routeIs('register') ? 'd-none' : '' }}">
    <!-- Brand Logo -->
    <a href="/">
        <img src="{{ url('/assets/logo6.png') }}"
             style=" margin-left: 25%;  width: 100px; height: 100px; border-radius: 8px;" alt="Logo">
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block">
                    @if (Auth::user())
                        {{ Auth::user()->name }}  <strong>{{ __('crud.Welcome') }}</strong>
                    @endif
                </a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                @auth
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link {{ Request::is('home') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-home"></i>
                            <p>{{ __('crud.Dashboard') }}</p>
                        </a>
                    </li>
                    
<li class="nav-item has-treeview">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-store"></i>
        <p>
            {{ app()->getLocale() == 'ar' ? 'إدارة المتجر' : 'Store Management' }}
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="{{ route('sliders.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('Sliders') }}</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('country.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('Country') }}</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('city.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('City') }}</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('category.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('Category') }}</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('sub_category.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('Sub Category') }}</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('sellers.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('Sellers') }}</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('web.cart.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('Cart') }}</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('web.orders.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('Seller Orders') }}</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('delevery_price.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('Delivery Orders') }}</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('desginAndSketch_orders.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('crud.desginAndSketch_orders') }}</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('opportunity_order.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('Opportunity Orders') }}</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('products.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('Products') }}</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('coupons.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ __('Coupons') }}</p>
            </a>
        </li>

    </ul>
</li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <p>{{ __('crud.Users Managements') }} <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('users.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>{{ __('crud.Users') }}</p>
                                </a>
                            </li>

                             
                        </ul>
                    </li>

                    <li class="nav-header">{{ __('crud.Apps') }}</li>
   <li class="nav-item has-treeview">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-concierge-bell"></i>
        <p>
            {{ app()->getLocale() == 'ar' ? 'الخدمات' : 'Services' }}
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('services.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ app()->getLocale() == 'ar' ? 'قائمة الخدمات' : 'Service List' }}</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('service_orders.index') }}"
               class="nav-link {{ Request::is('orders') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ app()->getLocale() == 'ar' ? 'طلبات الخدمة' : 'Service Orders' }}</p>
            </a>
        </li>
    </ul>
</li>


<li class="nav-item">
    <a href="{{ route('houses.index') }}" class="nav-link">
        <i class="nav-icon fas fa-building"></i>
        <p>{{ app()->getLocale() == 'ar' ? 'العروض العقارية' : 'Real Estate Offers' }}</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('opportunities.index') }}" class="nav-link">
        <i class="nav-icon fas fa-handshake"></i>
        <p>{{ app()->getLocale() == 'ar' ? 'شارك RCT' : 'Join RCT' }}</p>
    </a>
</li>

<li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-hands-helping"></i>
        <p>
            {{ app()->getLocale() == 'ar' ? 'تعاون وتطوير' : 'Collaboration & Development' }}
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('rawland.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ app()->getLocale() == 'ar' ? 'أرض خام' : 'Raw Land' }}</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('oldbuildings.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ app()->getLocale() == 'ar' ? 'بناء قديم' : 'Old Buildings' }}</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('formschema.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ app()->getLocale() == 'ar' ? 'المخططات' : 'Schemes' }}</p>
            </a>
        </li>
    </ul>
</li>


                    <li class="nav-item">
                       <a href="#" class="nav-link">
    <i class="nav-icon fas fa-calculator"></i>
    <p>
        {{ app()->getLocale() == 'ar' ? 'الحاسبة والمشاريع' : 'Calculator & Projects' }} 
        <i class="right fas fa-angle-left"></i>
    </p>
</a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('all-app-data.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>{{ __('crud.App Data') }}</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('builds.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>{{ __('crud.Building') }}</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('buildtypes.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>{{ __('crud.Build Types') }}</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('floors.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>{{ __('crud.Floors') }}</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('complexes.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>{{ __('crud.Complex') }}</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('orders.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>{{ __('crud.Orders') }}</p>
                                </a>
                            </li>
                            <li class="nav-item">
    <a href="{{ route('services.index') }}" class="nav-link">
        <i class="far fa-circle nav-icon"></i>
        <p>{{ app()->getLocale() == 'ar' ? 'الخدمات' : 'Services' }}</p>
    </a>
</li>

                        </ul>
                    </li>

                  <li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-drafting-compass"></i>
        <p>
            {{ app()->getLocale() == 'ar' ? 'التصاميم والمخططات' : 'Designs & Sketches' }}
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('designs.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ app()->getLocale() == 'ar' ? 'التصاميم' : 'Designs' }}</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('sketches.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ app()->getLocale() == 'ar' ? 'المخططات' : 'Sketches' }}</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('preferables.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>{{ app()->getLocale() == 'ar' ? 'حسب الرغبة' : 'Custom Requests' }}</p>
            </a>
        </li>
    </ul>
</li>


        
<li class="nav-item">
    <a href="{{ route('clients.index') }}" class="nav-link">
        <i class="nav-icon fas fa-user-friends"></i>
        <p>{{ app()->getLocale() == 'ar' ? 'العملاء' : 'Clients' }}</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('notifications.index') }}" class="nav-link">
        <i class="nav-icon fas fa-bell"></i>
        <p>{{ app()->getLocale() == 'ar' ? 'الإشعارات' : 'Notifications' }}</p>
    </a>
</li>

<!--<li class="nav-item">-->
<!--    <a href="{{ route('receipts.index') }}" class="nav-link">-->
<!--        <i class="nav-icon fas fa-receipt"></i>-->
<!--        <p>{{ app()->getLocale() == 'ar' ? 'الإيصالات' : 'Receipts' }}</p>-->
<!--    </a>-->
<!--</li>-->

<li class="nav-item">
    <a href="{{ route('all-terms.index') }}" class="nav-link">
        <i class="nav-icon fas fa-shield-alt"></i>
        <p>{{ app()->getLocale() == 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy' }}</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('conditions.index') }}" class="nav-link">
        <i class="nav-icon fas fa-file-contract"></i>
        <p>{{ app()->getLocale() == 'ar' ? 'الشروط والأحكام' : 'Terms & Conditions' }}</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('who-we-are.index') }}" class="nav-link">
        <i class="nav-icon fas fa-info-circle"></i>
        <p>{{ app()->getLocale() == 'ar' ? 'من نحن' : 'About Us' }}</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('Intellectual_policy.index') }}" class="nav-link">
        <i class="nav-icon fas fa-copyright"></i>
        <p>{{ app()->getLocale() == 'ar' ? 'سياسة الملكية الفكرية' : 'Intellectual Policy' }}</p>
    </a>
</li>


                   <li class="nav-item">
    <a class="nav-link" href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="nav-icon fas fa-sign-out-alt" style="color: red;"></i>
        <p style="color: red; margin-left: 5px;">{{ app()->getLocale() == 'ar' ? 'تسجيل الخروج' : 'Logout' }}</p>
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</li>
          @endauth
          <li>
    .
</li>
      <li>
   .  
</li>
      <li>
     .
</li>
      
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ __('crud.Dashboard') }}</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    @yield('content')

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- ChartJS -->
<script src="{{ asset('plugins/chart.js/Chart.min.js') }}"></script>
<!-- Sparkline -->
<script src="{{ asset('plugins/sparklines/sparkline.js') }}"></script>
<!-- JQVMap -->
<script src="{{ asset('plugins/jqvmap/jquery.vmap.min.js') }}"></script>
<script src="{{ asset('plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
<!-- jQuery Knob Chart -->
<script src="{{ asset('plugins/jquery-knob/jquery.knob.min.js') }}"></script>
<!-- daterangepicker -->
<script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<!-- Summernote -->
<script src="{{ asset('plugins/summernote/summernote-bs4.min.js') }}"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('dist/js/adminlte.js') }}"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="{{ asset('dist/js/pages/dashboard.js') }}"></script>

@livewireScripts
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
 