@extends('layouts.app')

@section('content')

    <div class="container mt-5">
        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type', 'info') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="row justify-content-center">
            <div class="searchbar mt-0 mb-4 col-12">
                <div class="row">

                    <div class="card-body">
                        <table class="table table-hover table-striped">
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
                                <th>{{ __('Sellers') }}</th>
                                <th>{{ __('Clients') }}</th>
                                <th>{{ __('Status Payment') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($sellerOrders as $order)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ optional($order->product)->name ?? 'NONE' }}</td>
                                    <td>{{ $order->price }}</td>
                                    <td>{{ $order->quantity ?? 0 }}</td>
                                    <td>{{ optional($order->product)->discount ?? 0 }}</td>
                                    <td>{{ $order->tax }}</td>
                                    <td>{{ optional($order->ProductOrder->coupon)->discount ?? 0 }}</td>
                                    <td>{{ $order->total }}</td>
                                    <td>{{ optional($order->ProductOrder->seller)->name ?? "NONE" }}</td>
                                    <td>{{ optional($order->user)->name ?? "NONE" }}</td>
                                    <td>{{ $order->productOrder->status }}</td>
                                    <td>{{ $order->status }}</td>
                                    <td>
                                        <a href="{{ route('web.seller-orders.show', $order->id) }}"
                                            class="btn btn-primary btn-sm mx-1">
                                             <i class="fas fa-eye"></i>
                                         </a>
                                    </td>
                            @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $sellerOrders->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        .card {
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: bold;
        }

        .img-thumbnail {
            max-width: 100px;
            max-height: 100px;
        }

        .badge {
            font-size: 0.75rem;
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }

        .table-bordered {
            border-color: #dee2e6;
        }

        .btn {
            margin-right: 5px;
        }

        .btn i {
            margin-right: 5px;
        }

        .alert-dismissible .btn-close {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
        }

        .alert-dismissible .btn-close {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
        }


        .user-status-cell strong {
            color: #333;
        }

        .user-status-cell em {
            color: #6c757d;
        }

    </style>

@endsection
