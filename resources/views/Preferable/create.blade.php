@extends('layouts.app')

@section('content')
    <div class="container">
        <h1><i class="icon ion-md-add"></i> إنشاء عنصر مفضل جديد</h1>

        <form action="{{ route('preferables.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

              {{-- الوصف --}}
        <div class="mb-3">
            <label for="description_ar" class="form-label">الوصف (بالعربية)</label>
            <textarea class="form-control" id="description_ar" name="description_ar" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="description_en" class="form-label">الوصف (بالإنجليزية)</label>
            <textarea class="form-control" id="description_en" name="description_en" rows="3" required></textarea>
        </div>
            <div class="form-group">
                <label for="orderNumber"><i class="icon ion-md-list-box"></i> رقم الطلب</label>
                <input type="text" name="orderNumber" class="form-control" value="{{ old('orderNumber') }}" required>
            </div>

            <div class="form-group">
                <label for="user_id"><i class="icon ion-md-person"></i> المستخدم</label>
                <select name="user_id" class="form-control" required>
                    <option value="">-- اختر المستخدم --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="file"><i class="icon ion-md-paper"></i> تحميل ملف (اختياري)</label>
                <input type="file" name="file" class="form-control">
                <small class="form-text text-muted">أنواع الملفات المسموح بها: jpeg, png, jpg, gif, svg, pdf, doc, docx, xlsx</small>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="icon ion-md-add"></i> إنشاء
            </button>
            <a href="{{ route('preferables.index') }}" class="btn btn-secondary">
                <i class="icon ion-md-arrow-back"></i> العودة
            </a>
        </form>
    </div>
@endsection
