<!-- resources/views/deleveryPrice/create.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">تعديل سعر التوصيل</h2>


    <form action="{{ route('delevery_price.update', $deleveryPrice) }}" method="POST">
        @csrf
        @method('PUT')


        <div class="mb-3">
            <label for="name_en" class="form-label">طريقة التوصيل (بالعربية)</label>
            <textarea class="form-control" id="name_ar" name="name_ar" rows="3" required>{{ old('name_ar', $deleveryPrice->getTranslation('name', 'ar')) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="name_en" class="form-label">طريقة التوصيل (بالإنجليزية)</label>
            <textarea class="form-control" id="name_en" name="name_en" rows="3" required>{{ old('name_en', $deleveryPrice->getTranslation('name', 'en')) }}</textarea>
        </div>
          <div class="mb-3">
    <label class="form-label">السعر</label>
    <input type="number" name="price" class="form-control" required 
           value="{{ old('price', $deleveryPrice->price) }}">
</div>
        <!-- Action Buttons -->
        <div class="d-flex justify-content-between mt-3">
            <button type="submit" class="btn btn-success">تحديث</button>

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
