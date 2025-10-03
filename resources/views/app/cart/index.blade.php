@php use App\Helpers\Helper; @endphp
@extends('layouts.app')

@section('content')

    <div class="container mt-5">

        <a href="{{ route('category.create') }}" class="btn btn-primary mb-3">
            {{ __('Create Category') }}
        </a>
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
                                <th>{{ __('UUID') }}</th>
                                <th>{{ __('Clients') }}</th>
                                <th>{{ __('Coupons') }}</th>
                                <th>{{ __('Total') }}</th>
                                <th>{{ __('Sellers') }}</th>
                                <th>{{ __('Status Payment') }}</th>
                                <th>{{ __('Created At') }}</th>
                                <th>{{ __('Actions') }}</th>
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
                                    <td>{{ optional($cart->seller)->name ?? "NONE" }}</td>
                                    <td>{{ $cart->status }}</td>
                                    <td>{{ Helper::formatDate($cart->created_at, 'Y-m-d H:i:s A') }}</td>
                                    <td>
                                        <a href="{{ route('web.cart.show', $cart->id) }}"
                                            class="btn btn-primary btn-sm mx-1">
                                             <i class="fas fa-eye"></i>
                                         </a>
                                    </td>
                            @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $carts->links() }}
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
