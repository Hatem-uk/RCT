@extends('layouts.app')

@section('content')
    <div class="container mt-5" dir="rtl" style="text-align: right;">
        <h1>{{ __('Edit Category') }}</h1>

        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type', 'info') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif


        <div class="row">
            <div class="col-12">
                <div class="card">
                    <form action="{{ route('sub_category.update', $subCategory->id) }}" method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Name Arabic') }}</label>
                                        <input name="name_ar" class="form-control" id="name_ar" type="text"
                                               value="{{ $subCategory->getTranslation('name', 'ar') }}"
                                               placeholder="{{ __('Name Arabic') }}"/>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Name English') }}</label>
                                        <input name="name_en" class="form-control" id="name_en" type="text"
                                               value="{{ $subCategory->getTranslation('name', 'en') }}"
                                               placeholder="{{ __('Name English') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Category') }}</label>
                                        <select class="form-control" name="category_id" id="category">
                                            @foreach($categories as $id => $name)
                                                <option
                                                    {{ $subCategory->category_id == $id ? 'selected' : '' }} value="{{ $id }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Image') }}</label>
                                        <input name="image" accept="image/*" type="file" class="form-control"
                                               id="image"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Description Arabic') }}</label>
                                        <textarea name="description_ar" class="form-control" id="description_ar"
                                                  rows="8"
                                                  placeholder="{{ __('Description Arabic') }}">{{ $subCategory->getTranslation('description', 'ar') }}</textarea>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Description English') }}</label>
                                        <textarea name="description_en" class="form-control" id="description_en"
                                                  rows="8"
                                                  placeholder="{{ __('Description English') }}">{{ $subCategory->getTranslation('description', 'en') }}</textarea>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Status') }}</label>
                                        <select class="form-control" name="status" id="status">
                                            <option
                                                {{ $subCategory->status == 1 ? 'selected' : '' }} value="1">{{ __('Active') }}</option>
                                            <option
                                                {{ $subCategory->status ==  0 ? 'selected' : '' }} value="0">{{ __('Inactive') }}</option>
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
@endsection
