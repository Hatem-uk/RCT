@extends('layouts.app')

@section('content')
<div class="container">
    <h1>إنشاء   مخطط جديد</h1>

    {{-- Check for any errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form for creating new sketch --}}
    <form action="{{ route('sketches.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

          {{-- الاسم --}}

 <div class="mb-3">
    <label for="name_ar" class="form-label">الاسم (بالعربية)</label>
    <textarea class="form-control" id="name_ar" name="name_ar" rows="3" required></textarea>
</div>
<div class="mb-3">
    <label for="name_en" class="form-label">الاسم (بالإنجليزية)</label>
    <textarea class="form-control" id="name_en" name="name_en" rows="3" required></textarea>
</div>
        {{-- الوصف --}}
        <div class="mb-3">
            <label for="description_ar" class="form-label">الوصف (بالعربية)</label>
            <textarea class="form-control" id="description_ar" name="description_ar" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="description_en" class="form-label">الوصف (بالإنجليزية)</label>
            <textarea class="form-control" id="description_en" name="description_en" rows="3" required></textarea>
        </div>
        {{-- Price --}}
        <div class="form-group">
            <label for="price">السعر</label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price') }}" required>
        </div>

        {{-- Image Upload --}}
        <div class="form-group">
            <label for="image">الصورة</label>
            <input type="file" class="form-control-file" id="image" name="image" accept="image/*" required>
        </div>

        {{-- Additional Images --}}
        <div class="form-group">
            <label for="image1">صورة إضافية 1</label>
            <input type="file" class="form-control-file" id="image1" name="image1" accept="image/*">
        </div>
        <div class="form-group">
            <label for="image2">صورة إضافية 2</label>
            <input type="file" class="form-control-file" id="image2" name="image2" accept="image/*">
        </div>
        <div class="form-group">
            <label for="image3">صورة إضافية 3</label>
            <input type="file" class="form-control-file" id="image3" name="image3" accept="image/*">
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="btn btn-primary">إنشاء مخطط</button>
    </form>
</div>
@endsection
