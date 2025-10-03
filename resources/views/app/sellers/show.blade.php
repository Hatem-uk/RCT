@php use App\Helpers\Helper; @endphp
@extends('layouts.app')

@section('content')
    <div class="container mt-5" dir="rtl" style="text-align: right;">
        <h1 class="fw-bold text-dark mb-4 animate__animated animate__fadeInDown animate__delay-0.5s">{{ __('Seller Details') }}</h1>

        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type', 'info') }} alert-dismissible fade show animate__animated animate__fadeInUp animate__delay-1s" role="alert">
                <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card shadow-lg border-0 animate__animated animate__fadeInUp animate__delay-1s hover-card">
                    <div class="card-body">
                        <div class="d-flex py-3 justify-content-between flex-wrap-reverse align-items-center">
                            <div class="animate__animated animate__fadeInLeft animate__delay-1s">
                                @foreach ([ 
                                    'Name' => $seller->name,
                                    'Email' => $seller->email,
                                    'Website' => $seller->website,
                                    'Id Card' => $seller->id_card,
                                    'Phone' => $seller->phone
                                ] as $label => $value)
                                    <p class="detail-label" title="{{ $value }}">{{ __($label) }}:
                                        <span class="detail-value">{{ $value }}</span>
                                    </p>
                                @endforeach
                            </div>
                            <div id="image" class="animate__animated animate__zoomIn animate__delay-2s">
                                <img width="150" height="150" src="{{ asset($seller->logo) }}"
                                     alt="{{ $seller->name }}"
                                     class="rounded-circle shadow-sm border border-3 border-light"
                                     title="{{ $seller->name }}">
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between py-2 flex-wrap animate__animated animate__fadeInUp animate__delay-2s">
                            <p class="detail-label">{{ __('Bank Account Number') }}:
                                <span class="detail-value" title="{{ $seller->bank_account_number }}">{{ $seller->bank_account_number }}</span>
                            </p>
                            <p class="detail-label">{{ __('City') }}:
                                <span class="detail-value" title="{{ app()->getLocale() == 'ar' ? $seller->city->name_ar : $seller->city->name_en }}">
                                    {{ app()->getLocale() == 'ar' ? $seller->city->name_ar : $seller->city->name_en }}
                                </span>
                            </p>
                               <p class="detail-label">{{ __('Neighborhood') }}:
                                <span class="detail-value">{{ $seller->neighborhood }}</span>
                            </p>
                            <p class="detail-label">{{ __('Status') }}:
                                <span class="badge bg-{{ $seller->status === 'approved' ? 'success' : ($seller->status === 'pending' ? 'warning text-dark' : 'secondary') }} px-3 py-2">
                                    {!! Helper::statusShow($seller->status) !!}
                                </span>
                            </p>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between py-2 flex-wrap animate__animated animate__fadeInUp animate__delay-3s">
                            <p class="detail-label">{{ __('Created At') }}:
                                <span class="detail-value">{{ Helper::formatDate($seller->created_at) }}</span>
                            </p>
                            <p class="detail-label">{{ __('Updated At') }}:
                                <span class="detail-value">{{ Helper::formatDate($seller->updated_at) }}</span>
                            </p>
                         
                        </div>

                        <!-- Action Buttons (Update & Delete) -->
                        <div class="d-flex justify-content-end mt-3">
                            <a href="{{ route('sellers.edit', $seller->id) }}" class="btn btn-primary me-2 animate__animated animate__fadeInUp animate__delay-4s">
                                <i class="bi bi-pencil"></i> {{ __('Update') }}
                            </a>
                            <button class="btn btn-danger animate__animated animate__fadeInUp animate__delay-4s" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="bi bi-trash"></i> {{ __('Delete') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">{{ __('Confirm Deletion') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{ __('Are you sure you want to delete this seller? This action cannot be undone.') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <form action="{{ route('sellers.destroy', $seller->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Styles --}}
    <style>
        @import url('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');

        .detail-label {
            font-weight: bold;
            color: #000;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .detail-value {
            color: #000;
            font-size: 1.2rem;
            font-weight: 500;
            transition: color 0.3s ease-in-out;
        }

        .detail-value:hover {
            color: #3fa0a1;
            cursor: pointer;
        }

        #image {
            transition: transform 0.3s ease-in-out;
        }

        #image:hover {
            transform: scale(1.1);
        }

        .hover-card {
            transition: all 0.3s ease-in-out;
        }

        .hover-card:hover {
            transform: scale(1.03);
            box-shadow: 0 0 20px rgba(63, 160, 161, 0.3);
        }

        .card {
            border-radius: 1rem;
            background-color: #f8f9fa;
        }

        .card-body {
            padding: 2rem;
        }

        .alert {
            margin-top: 20px;
            border-radius: 0.5rem;
            font-size: 1.1rem;
            padding: 1rem 1.5rem;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            transition: opacity 0.5s ease-in-out;
        }

        .modal-content {
            border-radius: 1rem;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .btn {
            transition: transform 0.3s ease;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        @media only screen and (max-width: 600px) {
            #image {
                display: flex;
                margin-bottom: 10px;
                flex-basis: 100%;
                align-items: center;
                justify-content: center;
            }
        }
    </style>
@endsection
