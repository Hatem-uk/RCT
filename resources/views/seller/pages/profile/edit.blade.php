@extends('seller.layouts.master')
@section('title', __('Edit Profile'))
@section('content')
    <div class="container mt-5" dir="rtl" style="text-align: right;">
        <h1>{{ __('Edit Sellers') }}</h1>

        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type', 'info') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif


        <div class="row">
            <div class="col-12">
                <div class="card">
                    <form action="{{ route('seller.profile.update', $seller->id) }}" method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="name_ar">{{ __('Name Arabic') }}</label>
                                        <input name="name_ar" class="form-control" id="name_ar" type="text"
                                               value="{{ $seller->getTranslation('name', 'ar') }}"
                                               placeholder="{{ __('Name Arabic') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="name_en">{{ __('Name English') }}</label>
                                        <input name="name_en" class="form-control" id="name_en" type="text"
                                               value="{{ $seller->getTranslation('name', 'en') }}"
                                               placeholder="{{ __('Name English') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">{{ __('Email') }}</label>
                                        <input name="email" type="email" class="form-control" id="email"
                                               value="{{ $seller->email }}"
                                               placeholder="{{ __('Email') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="password">{{ __('Password') }}</label>
                                        <input name="password" type="password" class="form-control" id="password"
                                               placeholder="{{ __('Password') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="phone">{{ __('Phone') }}</label>
                                        <input name="phone" class="form-control" id="phone" type="tel"
                                               value="{{ $seller->phone }}"
                                               placeholder="{{ __('Phone') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('City') }}</label>
                                        <select class="form-control" name="city_id" id="city">
                                            @php
                                                $lang = app()->getLocale();
                                            @endphp
                                            @foreach($cities as $id => $city)
                                                <option
                                                    value="{{ $city->id }}">{{ $lang == 'ar' ? $city['name_ar'] : $city['name_en'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label"
                                               for="neighborhood_en">{{ __('Neighborhood English') }}</label>
                                        <input name="neighborhood_en" class="form-control" id="neighborhood_en"
                                               type="text" value="{{ $seller->getTranslation('neighborhood', 'en') }}"
                                               placeholder="{{ __('Neighborhood English') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label"
                                               for="neighborhood_ar">{{ __('Neighborhood Arabic') }}</label>
                                        <input name="neighborhood_ar" class="form-control" id="neighborhood_ar"
                                               type="text" value="{{ $seller->getTranslation('neighborhood', 'ar ') }}"
                                               placeholder="{{ __('Neighborhood Arabic') }}"/>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark mb-3 fs-5">{{ __('Category') }}</label>
                                        <div class="row g-3">
                                            @foreach($categories as $id => $name)
                                                @php
                                                    $isChecked = in_array($id, $seller->categories->pluck('id')->toArray() ?? []);
                                                @endphp
                                                <div class="col-6 col-md-4">
                                                    <div class="category-tile-wrapper">
                                                        <input type="checkbox"
                                                               class="d-none category-checkbox"
                                                               name="category_id[]"
                                                               value="{{ $id }}"
                                                               id="category_{{ $id }}"
                                                            {{ $isChecked ? 'checked' : '' }}>

                                                        <label class="category-tile" for="category_{{ $id }}">
                                                            <div class="checkmark"></div>
                                                            <span>{{ $name }}</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <style>
                                    .category-tile-wrapper {
                                        position: relative;
                                    }

                                    .category-tile {
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        padding: 1.2rem;
                                        border: 2px solid #ddd;
                                        border-radius: 15px;
                                        background-color: #f8f9fa;
                                        text-align: center;
                                        cursor: pointer;
                                        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05);
                                        transition: all 0.3s ease;
                                        position: relative;
                                        font-weight: 500;
                                        color: #1f2630;
                                        min-height: 90px;
                                    }

                                    .category-tile:hover {
                                        background-color: #e9f7f6;
                                        border-color: #3fa0a1;
                                        transform: scale(1.03);
                                        box-shadow: 0 6px 12px rgba(63, 160, 161, 0.2);
                                    }

                                    .category-checkbox:checked + .category-tile {
                                        background-color: #3fa0a1;
                                        color: #fff;
                                        border-color: #3fa0a1;
                                        box-shadow: 0 6px 12px rgba(63, 160, 161, 0.4);
                                        transform: scale(1.05);
                                    }

                                    .category-checkbox:checked + .category-tile .checkmark::after {
                                        content: "✔";
                                        color: white;
                                        font-size: 1.2rem;
                                    }

                                    .checkmark {
                                        position: absolute;
                                        top: 8px;
                                        right: 12px;
                                        width: 20px;
                                        height: 20px;
                                        background-color: transparent;
                                        border-radius: 50%;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                    }

                                    .category-checkbox:checked + .category-tile .checkmark {
                                        background-color: rgba(255, 255, 255, 0.25);
                                    }
                                </style>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="logo">{{ __('Logo') }}</label>
                                        <input name="logo" type="file" accept="image/*" class="form-control" id="logo"
                                               placeholder="{{ __('Logo') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="website">{{ __('Website') }}</label>
                                        <input name="website" type="url" class="form-control" id="website"
                                               value="{{ $seller->website }}"
                                               placeholder="{{ __('Website') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="id_card">{{ __('Id Card') }}</label>
                                        <input name="id_card" type="number" min="0" class="form-control" id="id_card"
                                               value="{{ $seller->id_card }}"
                                               placeholder="{{ __('Id Card') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label"
                                               for="commercial_register">{{ __('Commercial Register') }}</label>
                                        <input name="commercial_register" type="file" class="form-control"
                                               id="commercial_register"
                                               placeholder="{{ __('Commercial Register') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label"
                                               for="tax_certificate">{{ __('Tax Certificate') }}</label>
                                        <input name="tax_certificate" type="file" class="form-control"
                                               id="tax_certificate"
                                               placeholder="{{ __('Tax Certificate') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label"
                                               for="bank_account_number">{{ __('Bank Account Number') }}</label>
                                        <input name="bank_account_number" type="number" min="0" class="form-control"
                                               id="bank_account_number"
                                               value="{{ $seller->bank_account_number }}"
                                               placeholder="{{ __('Bank Account Number') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Status') }}</label>
                                        <select class="form-control" name="status" id="status">
                                            <option
                                                {{ $seller->status == 'disapproved' ? 'selected' : '' }} value="disapproved">{{ __('Disapproved') }}</option>
                                            <option
                                                {{ $seller->status == 'approved' ? 'selected' : '' }} value="approved">{{ __('Approved') }}</option>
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
@endsection
