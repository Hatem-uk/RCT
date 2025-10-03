@extends('layouts.app')

@section('content')

    <div class="container mt-5">

        <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
            {{ __('Create Products') }}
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
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Description') }}</th>
                                <th>{{ __('Image') }}</th>
                                <th>{{ __('Price') }}</th>
                                <th>{{ __('Discount') }}</th>
                                <th>{{ __('Tax') }}</th>
                                <th>{{ __('Total Price') }}</th>
                                <th>{{ __('Quantity') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->description }}</td>
                                    <td>
                                        <img src="{{ asset($product->image) }}" width="150" height="80" alt="{{ $product->name }}">
                                    </td>
                                    <td>{{ $product->normalPrice }}</td>
                                    <td>{{ $product->discount }}</td>
                                    <td>15%</td>
<td>{{ $product->price  }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td class="actions-column">
                                        <div class="d-flex align-items-center">

                                            <a href="{{ route('products.show', $product->id) }}"
                                               class="btn btn-primary btn-sm mx-1">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('products.edit', $product->id) }}"
                                               class="btn btn-warning btn-sm mx-1">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                                  class="d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm mx-1"
                                                        onclick="return confirm('Are you sure you want to delete this house?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>

                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $products->links() }}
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
