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
                        <h4>{{ __('Opportunity Order') }}</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-striped">
                            <thead>
                            <tr>
                                <th>{{ __('Cost') }}</th>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Clients') }}</th>
                                <th>{{ __('Quantity') }}</th>
                                <th>{{ __('Card Number') }}</th>
                                <th>{{ __('Card Date') }}</th>
                                <th>{{ __('Phone') }}</th>
                                <th>{{ __('Image') }}</th>
                                <th>{{ __('Created At') }}</th>
                            </tr>

                            <?php
                            $opportunityOther = \App\Models\OperUserDetail::where('user_id', $opportunity->user_id)->where('opportunity_id', $opportunity->opportunity_id)->first();
                            ?>
                            </thead>
                            <tbody>
                            <td>{{ optional($opportunity)->cost ?? '' }}</td>
                            <td>{{ optional($opportunity->Opportunity)->name ?? '' }}</td>
                            <td>{{ $opportunityOther->user_name ?? 'NONE' }}</td>
                            <td>{{ optional($opportunity)->quantity ?? 0 }}</td>
                            <td>{{ $opportunityOther->card_number }}</td>
                            <td>{{ $opportunityOther->card_date }}</td>
                            <td>{{ $opportunityOther->phone }}</td>
                            <td>
                                <img src="{{ $opportunityOther->image }}" alt="{{ $opportunityOther->user_name }}">
                            </td>
                            <td>{{ Helper::formatDate($opportunity->created_at, 'Y-m-d H:i:s A') }}</td>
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
