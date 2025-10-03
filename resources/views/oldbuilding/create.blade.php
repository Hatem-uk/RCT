@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">إضافة مبنى قديم</h2>
    <form action="{{ route('oldbuildings.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group mb-3">
            <label for="identity">ملف الهوية</label>
            <input type="file" name="identity" class="form-control">
        </div>
        <div class="form-group mb-3">
            <label for="electronic_instrument">ملف الصك الإلكتروني</label>
            <input type="file" name="electronic_instrument" class="form-control">
        </div>
        <div class="form-group mb-3">
            <label for="city_name">اسم المدينة</label>
            <input type="text" name="city_name" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label for="district_name">اسم الحي</label>
            <input type="text" name="district_name" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label for="price">السعر</label>
            <input type="number" name="price" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label for="location">الموقع</label>
            <input type="text" name="location" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label for="status">الحالة</label>
            <select name="status" class="form-control">
                <option value="pending">معلق</option>
                <option value="approve">مقبول</option>
                <option value="refused">مرفوض</option>
            </select>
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
