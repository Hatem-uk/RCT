@extends('layouts.app')

@section('content')
    <div class="container mt-5" dir="rtl" style="text-align: right;">
        <h1 class="mb-4">تعديل البناء</h1>

        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('alert.title') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('buildtypes.update', $buildtype) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- الاسم بالعربي -->
                <x-inputs.group class="col-sm-12">
                    <x-inputs.text
                        name="name_ar"
                        label="الاسم (بالعربية)"
                        :value="old('name_ar', $buildtype->getTranslation('name', 'ar'))"
                        placeholder="الاسم (بالعربية)"
                        required
                    ></x-inputs.text>
                </x-inputs.group>

                <!-- الاسم بالانجليزي -->
                <x-inputs.group class="col-sm-12">
                    <x-inputs.text
                        name="name_en"
                        label="الاسم (بالإنجليزية)"
                        :value="old('name_en', $buildtype->getTranslation('name', 'en'))"
                        placeholder="الاسم (بالإنجليزية)"
                        required
                    ></x-inputs.text>
                </x-inputs.group>

                <!-- السعر -->
                <x-inputs.group class="col-sm-12">
                    <x-inputs.number
                        name="price"
                        label="السعر"
                        :value="old('price', $buildtype->price)"
                        step="0.01"
                        placeholder="السعر"
                        required
                    ></x-inputs.number>
                </x-inputs.group>
            </div>

            <!-- زر التحديث -->
            <button type="submit" class="btn btn-primary">تحديث</button>
            <a href="{{ route('buildtypes.index') }}" class="btn btn-secondary">العودة</a>
        </form>
    </div>
@endsection
