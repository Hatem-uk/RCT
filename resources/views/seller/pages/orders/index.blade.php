@extends('seller.layouts.master')
@section('title', __('Orders'))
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
                    <h1>{{ __('Orders') }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('Orders') }}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>


    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            @if (session('alert'))
                <div class="alert alert-{{ session('alert.type', 'danger') }} alert-dismissible fade show" role="alert">
                    <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Price') }}</th>
                                        <th>{{ __('Discount') }}</th>
                                        <th>{{ __('Quantity') }}</th>
                                        <th>{{ __('Tax') }}</th>
                                        <th>{{ __('Coupons') }}</th>
                                        <th>{{ __('Total') }}</th>
                                        <th>{{ __('City') }}</th>
                                        <th>{{ __('district') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @isset($sellerOrders->productOrderItems)
                                        @foreach ($sellerOrders->productOrderItems as $order)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ optional($order->product)->name ?? 'NONE' }}</td>
                                                <td>{{ $order->price }}</td>
                                                <td>{{ $order->quantity ?? 0 }}</td>
                                                <td>{{ optional($order->product)->discount ?? 0 }}</td>
                                                <td>{{ $order->tax }}</td>
                                                <td>{{ optional($order->ProductOrder->coupon)->discount ?? 0 }}</td>
                                                <td>{{ $order->total }}</td>
                                                <td>{{ optional($order->ProductOrder->locationOrders)->city ?? 'NONE' }}</td>
                                                <td>{{ optional($order->ProductOrder->locationOrders)->district ?? 'NONE' }}</td>
                                                <td>{{ $order->status }}</td>
                                                <!-- Button trigger modal -->
                                                <td>
                                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                                        data-target="#exampleModal{{ $order->id }}">
                                                        {{ __('Change Status') }}
                                                    </button>
                                                </td>

                                                <!-- Modal -->
                                                <div class="modal fade" id="exampleModal{{ $order->id }}" tabindex="-1"
                                                    role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">
                                                                    {{ __('Change Status') }}:
                                                                    {{ optional($order->product)->name ?? 'NONE' }}</h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form action="{{ route('seller.orders.changeStatus', $order->id) }}"
                                                                method="post">
                                                                @csrf
                                                                @method('POST')
                                                                <div class="modal-body">
                                                                    <select name="status" id="status" class="form-control">
                                                                        <option value="pending">{{ __('Pending') }}</option>
                                                                        <option value="under delivery">
                                                                            {{ __('Under Delivery') }}
                                                                        </option>
                                                                        <option value="delivered">{{ __('Delivered') }}
                                                                        </option>
                                                                    </select>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-dismiss="modal">{{ __('Close') }}</button>
                                                                    <button type="submit"
                                                                        class="btn btn-primary">{{ __('Change') }}</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                        @endforeach
                                    @endisset
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Price') }}</th>
                                        <th>{{ __('Discount') }}</th>
                                        <th>{{ __('Quantity') }}</th>
                                        <th>{{ __('Tax') }}</th>
                                        <th>{{ __('Coupons') }}</th>
                                        <th>{{ __('Total') }}</th>
                                        <th>{{ __('City') }}</th>
                                        <th>{{ __('district') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Actions') }}</th>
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
        $(function() {
            $("#example1").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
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
