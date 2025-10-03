@php use App\Helpers\Helper; @endphp
@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type', 'info') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="row justify-content-center w-100">
            <div class="searchbar mt-0 mb-4 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ __('Orders') }}</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('UUID') }}</th>
                                    <th>{{ __('Clients') }}</th>
                                    <th>{{ __('Coupons') }}</th>
                                    <th>{{ __('Total') }}</th>
                                    <th>{{ __('Sellers') }}</th>
                                    <th>{{ __('City') }}</th>
                                    <th>{{ __('district') }}</th>
                                    <th>{{ __('Created At') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <td>{{ optional($item->ProductOrder)->uuid ?? '' }}</td>
                                <td>{{ optional($item->ProductOrder->user)->name ?? 'NONE' }}</td>
                                <td>{{ optional($item->ProductOrder->coupon)->discount ?? 0 }}</td>
                                <td>{{ optional($item->ProductOrder)->total }}</td>
                                <td>{{ optional($item->ProductOrder->seller)->name ?? 'NONE' }}</td>
                                <td>{{ optional($item->ProductOrder->locationOrders)->city ?? 'NONE' }}</td>
                                <td>{{ optional($item->ProductOrder->locationOrders)->district ?? 'NONE' }}</td>
                                <td>{{ Helper::formatDate($item->ProductOrder->created_at, 'Y-m-d H:i:s A') }}</td>
                            </tbody>
                        </table>

                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>{{ __('Coupon') }}</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('#') }}</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Code') }}</th>
                                    <th>{{ __('Discount') }}</th>
                                    <th>{{ __('Start Date') }}</th>
                                    <th>{{ __('End Date') }}</th>
                                    <th>{{ __('Sellers') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <td>{{ optional($item->ProductOrder->coupon)->id ?? '' }}</td>
                                <td>{{ optional($item->ProductOrder->coupon)->name ?? 'NONE' }}</td>
                                <td>{{ optional($item->ProductOrder->coupon)->code ?? 'NONE' }}</td>
                                <td>{{ optional($item->ProductOrder->coupon)->discount ?? 0 }}</td>
                                <td>{{ optional($item->ProductOrder->coupon)->start_date ?? 'NONE' }}</td>
                                <td>{{ optional($item->ProductOrder->coupon)->end_date ?? 'NONE' }}</td>
                                <td>{{ optional($item->ProductOrder->coupon)->seller?->name ?? 'NONE' }}</td>
                            </tbody>
                        </table>

                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>{{ __('Product Order Items') }}</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('UUID') }}</th>
                                    <th>{{ __('Clients') }}</th>
                                    <th>{{ __('Prodcts') }}</th>
                                    <th>{{ __('Discount') }}</th>
                                    <th>{{ __('Sellers') }}</th>
                                    <th>{{ __('Tax') }}</th>
                                    <th>{{ __('Price') }}</th>
                                    <th>{{ __('Total') }}</th>
                                    <th>{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <td>{{ optional($item->ProductOrder)->uuid ?? '' }}</td>
                                <td>{{ optional($item->user)->name ?? 'NONE' }}</td>
                                <td>{{ optional($item->product)->name ?? 'NONE' }}</td>
                                <td>{{ optional($item->product)->discount ?? 0 }}</td>
                                <td>{{ optional($item->ProductOrder)->seller?->name ?? 'NONE' }}</td>
                                <td>{{ optional($item->product)->tax ?? 'NONE' }}</td>
                                <td>{{ $item->price ?? 'NONE' }}</td>
                                <td>{{ $item->total }}</td>
                                <td>{{ $item->status }}</td>
                            </tbody>
                        </table>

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
