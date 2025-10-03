@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">إضافة فرصة جديدة</h2>
    
    {{-- Success Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
        </div>
    @endif

    {{-- Error Alert --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>⚠ يوجد أخطاء:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
        </div>
    @endif
    <form action="{{ route('opportunities.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group mb-3">
            <label for="name_ar">التصنيف (بالعربية)</label>
            <select name="name_ar" class="form-control" required>
                <option value="أرض خام">أرض خام</option>
                <option value="عقار قائم">عقار قائم</option>
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="name_en">التصنيف (بالإنجليزية)</label>
            <select name="name_en" class="form-control" required>
                <option value="Raw Land">Raw Land</option>
                <option value="Existing Property">Existing Property</option>
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="image1">صورة 1 (مطلوب)</label>
            <input type="file" name="image1" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label for="image2">صورة 2 (اختياري)</label>
            <input type="file" name="image2" class="form-control">
        </div>
        <div class="form-group mb-3">
            <label for="image3">صورة 3 (اختياري)</label>
            <input type="file" name="image3" class="form-control">
        </div>
        <div class="form-group mb-3">
            <label for="image4">صورة 4 (اختياري)</label>
            <input type="file" name="image4" class="form-control">
        </div>

        <div class="mb-3">
            <label for="location_ar" class="form-label">الموقع (بالعربية)</label>
            <textarea class="form-control" id="location_ar" name="location_ar" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="location_en" class="form-label">الموقع (بالإنجليزية)</label>
            <textarea class="form-control" id="location_en" name="location_en" rows="3" required></textarea>
        </div>
        <div class="form-group mb-3">
            <label for="total_price">السعر الإجمالي</label>
            <input type="number" name="total_price" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label for="opportunity_price">سعر الفرصة</label>
            <input type="number" name="opportunity_price" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label for="percent_number">النسبة المئوية</label>
            <input type="number" name="percent_number" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label for="number_time">مدة الفرصة</label>
            <input name="number_time" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label for="opportunity_count">عدد الفرص</label>
            <input type="number" name="opportunity_count" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="description_ar" class="form-label">الوصف (بالعربية)</label>
            <textarea class="form-control" id="description_ar" name="description_ar" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="description_en" class="form-label">الوصف (بالإنجليزية)</label>
            <textarea class="form-control" id="description_en" name="description_en" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">إرسال</button>
    </form>
</div>

<!-- CSS for RTL support -->
<style>
    .form-control {
        direction: rtl;
        text-align: right;
    }
    label {
        float: right;
    }
</style>
@endsection
