<!-- resources/views/whoWeAre/create.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">إنشاء صفحة  الخدمات  </h1>

    <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data" class="form">
        @csrf

          <!-- Name (Arabic) -->
          <div class="form-group">
            <label for="name_ar">الاسم (بالعربية)</label>
            <input type="text" class="form-control   @error('name_ar') is-invalid @enderror" id="name_ar" name="name_ar" required value="{{ old('name_ar') }}">

            @error('name_ar')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Name (English) -->
        <div class="form-group">
            <label for="name_en">الاسم (بالإنجليزية)</label>
            <input type="text" class="form-control   @error('name_en') is-invalid @enderror" id="name_en" name="name_en" required value="{{ old('name_en') }}">

            @error('name_en')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

  <!-- Description Input (Arabic) -->
  <div class="form-group">
    <label for="description_ar">الوصف (Arabic)</label>
    <textarea
        id="description_ar"
        name="description_ar"
        class="form-control @error('description_ar') is-invalid @enderror "
        rows="4"
        placeholder="أدخل الوصف هنا">{{ old('description_ar') }}</textarea>

    <!-- Validation Error -->
    @error('description_ar')
    <div class="invalid-feedback">
        {{ $message }}
    </div>
    @enderror
</div>

<!-- Description Input (English) -->
<div class="form-group">
    <label for="description_en">الوصف (English)</label>
    <textarea
        id="description_en"
        name="description_en"
        class="form-control @error('description_en') is-invalid @enderror "
        rows="4"
        placeholder="Enter the description here">{{ old('description_en') }}</textarea>

    <!-- Validation Error -->
    @error('description_en')
    <div class="invalid-feedback">
        {{ $message }}
    </div>
    @enderror
</div>
<div class="mb-3">
    <label class="form-label">السعر </label>
    <input type="text" name="price" class="form-control"  required>
</div>
        <!-- Action Buttons -->
        <div class="d-flex justify-content-between mt-3">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> حفظ
            </button>
            <a href="{{ route('who-we-are.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> إلغاء
            </a>
        </div>
    </form>
</div>

<!-- Font Awesome Icons for action buttons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<style>
    .form-label {
        font-weight: bold;
        font-size: 1.1rem;
    }
    textarea {
        resize: none;
    }
</style>
@endsection
