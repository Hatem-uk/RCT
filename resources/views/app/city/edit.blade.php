@extends('layouts.app')

@section('content')
    <div class="container mt-5" dir="rtl" style="text-align: right;">
        <h1>{{ __('Edit City') }}</h1>

        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type', 'info') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif


        <div class="row">
            <div class="col-12">
                <div class="card">
                    <form action="{{ route('city.update', $city->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Country') }}</label>
                                        <select class="form-control" name="country_id" id="country">
                                            @php
                                                $lang = app()->getLocale();
                                            @endphp
                                            @foreach($countries as $id => $country)
                                                <option
                                                    {{ $city->county_id == $country->id ? 'selected' :""}} value="{{ $country->id }}">{{ $lang == 'ar' ? $country['name_ar'] : $country['name_en'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Name Arabic') }}</label>
                                        <input name="name_ar" class="form-control" id="name_ar" type="text"
                                               value="{{ $city->name_ar }}"
                                               placeholder="{{ __('Name Arabic') }}"/>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Name English') }}</label>
                                        <input name="name_en" class="form-control" id="name_en" type="text"
                                               value="{{ $city->name_en }}"
                                               placeholder="{{ __('Name English') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Code') }}</label>
                                        <input name="code" class="form-control" id="code" type="text"
                                               value="{{ $city->code }}"
                                               placeholder="{{ __('Code') }}"/>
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
@endsection
