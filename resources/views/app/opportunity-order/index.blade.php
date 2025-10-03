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
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Quantity') }}</th>
                                <th>{{ __('Created At') }}</th>
                                <th>{{ __('User Status') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($opportunities as $opportunity)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $opportunity->Opportunity->name ?? 'NONE' }}</td>
                                    <td>{{ $opportunity->cost ?? 'NONE' }}</td>
                                    <td>{{ $opportunity->status ?? 'NONE' }}</td>
                                    <td>{{ $opportunity->quantity ?? 'NONE' }}</td>
                                    <td>{{ $opportunity->created_at ?? 'NONE' }}</td>
                                    <td>{{ $opportunity->user_status ?? 'NONE' }}</td>

                                    <td class="actions-column">
                                        <div class="d-flex align-items-center">

                                            <a href="{{ route('opportunity_order.show', $opportunity->id) }}"
                                               class="btn btn-primary btn-sm mx-1">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>

                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $opportunities->links() }}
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
