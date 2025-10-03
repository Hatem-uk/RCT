@extends('seller.layouts.master')
@section('title', __('Cart'))
@section('css')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('seller/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('seller/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('seller/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection
@section('content')

    <!-- Content Wrapper. Contains page content -->
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ __('Cart') }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('Cart') }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    @if (session('alert'))
        <div class="alert alert-{{ session('alert.type', 'danger') }} alert-dismissible fade show"
             role="alert">
            <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('UUID') }}</th>
                                    <th>{{ __('Clients') }}</th>
                                    <th>{{ __('Coupons') }}</th>
                                    <th>{{ __('Total') }}</th>
                                    <th>{{ __('Created At') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($carts as $cart)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $cart->uuid }}</td>
                                        <td>{{ optional($cart->user)->name ?? "NONE" }}</td>
                                        <td>{{ optional($cart->coupon)->discount ?? 0 }}</td>
                                        <td>{{ $cart->total }}</td>
                                        <td>{{ \App\Helpers\Helper::formatDate($cart->created_at, 'Y-m-d H:i:s A') }}</td>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('UUID') }}</th>
                                    <th>{{ __('Clients') }}</th>
                                    <th>{{ __('Coupons') }}</th>
                                    <th>{{ __('Total') }}</th>
                                    <th>{{ __('Created At') }}</th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection
@section('js')
    <!-- DataTables  & Plugins -->
    <script src="{{ asset('seller/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('seller/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('seller/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('seller/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('seller/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('seller/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('seller/plugins/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('seller/plugins/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ asset('seller/plugins/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ asset('seller/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('seller/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('seller/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script>
        $(function () {
            $("#example1").DataTable({
                "responsive": true, "lengthChange": false, "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
            });
        });
    </script>

@endsection
