@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">تعديل الخدمة</div>
        <div class="card-body">
            <form action="{{ route('services.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">الاسم (عربي)</label>
                    <input type="text" name="name_ar" class="form-control" value="{{ $service->name_ar }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">الاسم (إنجليزي)</label>
                    <input type="text" name="name_en" class="form-control" value="{{ $service->name_en }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">الوصف (عربي)</label>
                    <textarea name="description_ar" class="form-control" required>{{ $service->description_ar }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">الوصف (إنجليزي)</label>
                    <textarea name="description_en" class="form-control" required>{{ $service->description_en }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">السعر </label>
                    <input type="text" name="price" class="form-control" value="{{ $service->price }}" required>
                </div>
                <button type="submit" class="btn btn-success">تحديث</button>
            </form>
        </div>
    </div>
</div>
@endsection
