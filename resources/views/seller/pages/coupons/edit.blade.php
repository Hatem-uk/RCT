@extends('seller.layouts.master')
@section('title', __('Edit Coupons'))
@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h1 class="my-4">{{ __('Edit Coupons') }}</h1>

                    @if (session('alert'))
                        <div class="alert alert-{{ session('alert.type', 'info') }} alert-dismissible fade show"
                             role="alert">
                            <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif


                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <form action="{{ route('seller.coupon.update', $coupon->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PATCH')
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label"
                                                           for="category">{{ __('Name Arabic') }}</label>
                                                    <input name="name_ar" class="form-control" id="name_ar" type="text"
                                                           value="{{ $coupon->getTranslation('name', 'ar') }}"
                                                           placeholder="{{ __('Name Arabic') }}"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label"
                                                           for="category">{{ __('Name English') }}</label>
                                                    <input name="name_en" class="form-control" id="name_en" type="text"
                                                           value="{{ $coupon->getTranslation('name', 'en') }}"
                                                           placeholder="{{ __('Name English') }}"/>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label"
                                                           for="category">{{ __('Discount') }}</label>
                                                    <input name="discount" class="form-control" id="discount" min="0"
                                                           type="number" value="{{ $coupon->discount }}"
                                                           placeholder="{{ __('Discount') }}"/>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label"
                                                           for="category">{{ __('Start Date') }}</label>
                                                    <input name="start_date" class="form-control" id="start_date"
                                                           type="date" value="{{ $coupon->start_date }}"
                                                           placeholder="{{ __('Start Date') }}"/>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label"
                                                           for="category">{{ __('End Date') }}</label>
                                                    <input name="end_date" class="form-control" id="end_date"
                                                           type="date" value="{{ $coupon->end_date }}"
                                                           placeholder="{{ __('End Date') }}"/>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="category">{{ __('Sellers') }}</label>
                                                    <select class="form-control" name="seller_id" readonly
                                                            id="seller">
                                                        <option value="{{ auth('seller')->id() }}">{{ auth('seller')->user()->name ?? 'N/A' }}</option>
                                                    </select>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="text-center">
                                            <button type="submit"
                                                    class="btn btn-primary px-5">{{ __('Submit') }}</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

@endsection
