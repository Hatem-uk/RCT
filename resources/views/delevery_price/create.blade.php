@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">إضافة سعر توصيل</h2>

    <form action="{{ route('delevery_price.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name_en" class="form-label">طريقة التوصيل (بالعربية)</label>
            <textarea class="form-control" id="name_ar" name="name_ar" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="name_en" class="form-label">طريقة التوصيل (بالإنجليزية)</label>
            <textarea class="form-control" id="name_en" name="name_en" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">السعر</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">حفظ</button>
    </form>
</div>
@endsection
