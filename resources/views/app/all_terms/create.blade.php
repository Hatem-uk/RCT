@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('all-terms.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                إنشاء الشروط العامة
            </h4>

            <x-form
                method="POST"
                action="{{ route('all-terms.store') }}"
                class="mt-4"
            >
  <!-- terms Input (Arabic) -->
  <div class="form-group">
    <label for="terms_ar">الوصف (Arabic)</label>
    <textarea
        id="terms_ar"
        name="terms_ar"
        class="form-control @error('terms_ar') is-invalid @enderror "
        rows="4"
        placeholder="أدخل الوصف هنا">{{ old('terms_ar') }}</textarea>

    <!-- Validation Error -->
    @error('terms_ar')
    <div class="invalid-feedback">
        {{ $message }}
    </div>
    @enderror
</div>

<!-- terms Input (English) -->
<div class="form-group">
    <label for="terms_en">الوصف (English)</label>
    <textarea
        id="terms_en"
        name="terms_en"
        class="form-control @error('terms_en') is-invalid @enderror "
        rows="4"
        placeholder="Enter the terms here">{{ old('terms_en') }}</textarea>

    <!-- Validation Error -->
    @error('terms_en')
    <div class="invalid-feedback">
        {{ $message }}
    </div>
    @enderror
</div>

                <div class="mt-4">
                    <a href="{{ route('all-terms.index') }}" class="btn btn-light">
                        <i class="icon ion-md-return-left text-primary"></i>
                        العودة
                    </a>

                    <button type="submit" class="btn btn-primary float-right">
                        <i class="icon ion-md-save"></i>
                        حفظ
                    </button>
                </div>
            </x-form>
        </div>
    </div>
</div>
@endsection
