@extends('layouts.app')

@section('content')
    <div class="container mt-5" dir="rtl" style="text-align: right;">
        <h1 class="mb-4">تعديل العنصر المفضل</h1>

        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('alert.title') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('preferables.update', $preferable->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- الوصف --}}
            <div class="mb-3">
                <label for="description_ar" class="form-label">الوصف (بالعربية)</label>
                <textarea class="form-control" id="description_ar" name="description_ar" rows="3" required>{{ old('description_ar', $preferable->getTranslation('description', 'ar')) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="description_en" class="form-label">الوصف (بالإنجليزية)</label>
                <textarea class="form-control" id="description_en" name="description_en" rows="3" required>{{ old('description_en', $preferable->getTranslation('description', 'en')) }}</textarea>
            </div>
            {{-- رقم الطلب --}}
            <div class="mb-3">
                <label for="orderNumber" class="form-label">رقم الطلب</label>
                <input type="text" class="form-control" id="orderNumber" name="orderNumber" value="{{ old('orderNumber', $preferable->orderNumber) }}" required>
            </div>

            {{-- المستخدم --}}
            <div class="mb-3">
                <label for="user_id" class="form-label">المستخدم</label>
                <select class="form-control" id="user_id" name="user_id" required>
                    <option value="">-- اختر المستخدم --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id', $preferable->user_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- تحميل ملف --}}
            <div class="mb-3">
                <label for="file" class="form-label">تحميل ملف (اختياري)</label>
                <input type="file" class="form-control" id="file" name="file" value="{{ old('file', $preferable->file) }}">
                @if($preferable->file)
                    <small>الملف الحالي: {{ $preferable->file }}</small>
                @endif
            </div>

            {{-- زر التحديث --}}
            <button type="submit" class="btn btn-primary">تحديث</button>
            <a href="{{ route('preferables.index') }}" class="btn btn-secondary">العودة</a>
        </form>
    </div>

    <style>
        .form-label {
            font-weight: bold;
            color: #3fa0a1; /* Ocean Green */
        }

        .form-control {
            border-color: #ebebeb; /* Light Gray */
        }

        .form-control:focus {
            border-color: #3fa0a1; /* Ocean Green */
            box-shadow: 0 0 0 0.2rem rgba(63, 160, 161, 0.25); /* Light Ocean Green */
        }

        .btn-primary {
            background-color: #3fa0a1; /* Ocean Green */
            border-color: #3fa0a1;
        }

        .btn-primary:hover {
            background-color: #1f2630; /* Dark Blue-Gray */
            border-color: #1f2630;
        }

        .alert {
            margin-top: 20px;
            border-radius: 0.5rem;
            font-size: 1.1rem;
            padding: 1rem 1.5rem;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            transition: opacity 0.5s ease-in-out;
        }
    </style>
@endsection
