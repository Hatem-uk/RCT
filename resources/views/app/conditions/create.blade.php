@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('conditions.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i> العودة
                </a>
                إنشاء شرط
            </h4>

            <form method="POST" action="{{ route('conditions.store') }}" class="mt-4">
                @csrf

  <!-- condition Input (Arabic) -->
  <div class="form-group">
    <label for="condition_ar">الوصف (Arabic)</label>
    <textarea
        id="condition_ar"
        name="condition_ar"
        class="form-control @error('condition_ar') is-invalid @enderror "
        rows="4"
        placeholder="أدخل الوصف هنا">{{ old('condition_ar') }}</textarea>

    <!-- Validation Error -->
    @error('condition_ar')
    <div class="invalid-feedback">
        {{ $message }}
    </div>
    @enderror
</div>

<!-- condition Input (English) -->
<div class="form-group">
    <label for="condition_en">الوصف (English)</label>
    <textarea
        id="condition_en"
        name="condition_en"
        class="form-control @error('condition_en') is-invalid @enderror "
        rows="4"
        placeholder="Enter the condition here">{{ old('condition_en') }}</textarea>

    <!-- Validation Error -->
    @error('condition_en')
    <div class="invalid-feedback">
        {{ $message }}
    </div>
    @enderror
</div>

                <div class="mt-4">
                    <a href="{{ route('conditions.index') }}" class="btn btn-light">
                        <i class="icon ion-md-return-left text-primary"></i> العودة
                    </a>

                    <button type="submit" class="btn btn-primary float-right">
                        <i class="icon ion-md-save"></i> حفظ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
