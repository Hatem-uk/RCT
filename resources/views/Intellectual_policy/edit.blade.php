<!-- resources/views/Intellectual_policy/create.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">تعديل صفحة من نحن</h1>


    <form action="{{ route('Intellectual_policy.update', ['Intellectual_policy' => $Intellectual_policy->id]) }}" method="POST" enctype="multipart/form-data" class="form">
        @csrf
        @method('PUT')


        <div class="mb-3">
            <label for="description_ar" class="form-label">الوصف (بالعربية)</label>
            <textarea class="form-control" id="description_ar" name="description_ar" rows="3" required>{{ old('description_ar', $Intellectual_policy->getTranslation('description', 'ar')) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="description_en" class="form-label">الوصف (بالإنجليزية)</label>
            <textarea class="form-control" id="description_en" name="description_en" rows="3" required>{{ old('description_en', $Intellectual_policy->getTranslation('description', 'en')) }}</textarea>
        </div>
        <!-- Action Buttons -->
        <div class="d-flex justify-content-between mt-3">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> حفظ
            </button>
            <a href="{{ route('Intellectual_policy.index') }}" class="btn btn-secondary">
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
