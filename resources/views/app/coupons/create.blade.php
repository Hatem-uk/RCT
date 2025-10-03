@extends('layouts.app')

@section('content')
    <div class="container mt-5" dir="rtl" style="text-align: right;">
        <h1>{{ __('Create Coupons') }}</h1>

        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type', 'info') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif


        <div class="row">
            <div class="col-12">
                <div class="card">
                    <form action="{{ route('coupons.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Name Arabic') }}</label>
                                        <input name="name_ar" class="form-control" id="name_ar" type="text"
                                               placeholder="{{ __('Name Arabic') }}"/>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Name English') }}</label>
                                        <input name="name_en" class="form-control" id="name_en" type="text"
                                               placeholder="{{ __('Name English') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Discount') }}</label>
                                        <input name="discount" class="form-control" id="discount" min="0" type="number" value="0"
                                                  placeholder="{{ __('Discount') }}" />
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Start Date') }}</label>
                                        <input name="start_date" class="form-control" id="start_date" type="date" value="{{ date('Y-m-d') }}"
                                               placeholder="{{ __('Start Date') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('End Date') }}</label>
                                        <input name="end_date" class="form-control" id="end_date" type="date"
                                               placeholder="{{ __('End Date') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12" id="seller-parent">
                                    <div class="mb-3" >
                                        <label class="form-label" for="category">{{ __('Sellers') }}</label>
                                        <select class="form-control" name="seller_id[]" multiple id="seller">
                                            @foreach($sellers as $id => $name)
                                                <option value="{{ $id }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="type">{{ __('Type') }}</label>
                                        <select class="form-control" id="type">
                                            <option value="private">private</option>
                                            <option value="public">public</option>
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-5">{{ __('Submit') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>


    <style>
        .form-label {
            font-weight: bold;
            color: #3fa0a1; /* Ocean Green */
        }

        .form-control {
            border-color: #ebebeb; /* Light Gray */
        }

        .form-control:focus {
            border-color: #3fa0a1; /* Ocean Green */
            box-shadow: 0 0 0 0.2rem rgba(63, 160, 161, 0.25); /* Light Ocean Green */
        }

        .btn-primary {
            background-color: #3fa0a1; /* Ocean Green */
            border-color: #3fa0a1;
        }

        .btn-primary:hover {
            background-color: #1f2630; /* Dark Blue-Gray */
            border-color: #1f2630;
        }

        .alert {
            margin-top: 20px;
            border-radius: 0.5rem;
            font-size: 1.1rem;
            padding: 1rem 1.5rem;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            transition: opacity 0.5s ease-in-out;
        }

        .map-container {
            border: 1px solid #ddd;
            transition: all 0.3s ease-in-out; /* Smooth transition when expanding */
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const type = document.getElementById('type');
            const sellerParent = document.getElementById('seller-parent');
            const originalSellerHTML = sellerParent.outerHTML; // Save original HTML
            type.addEventListener('change', swatchType);
            function swatchType() {
                const selectedValue = type.value; // Get selected value
                if (selectedValue === 'public') {
                    sellerParent.remove();
                } else {
                    type.parentNode.insertAdjacentHTML('beforebegin', originalSellerHTML);

                }
            }
        });
    </script>
@endsection
