@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">تعديل فرصة جديدة</h2>
    <form action="{{ route('opportunities.update', $opportunity->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name_ar">التصنيف (بالعربية)</label>
            <select class="form-control" id="name_ar" name="name_ar" required>
                <option  value="أرض خام" {{ old('name_ar', $opportunity->name_ar) == 'سكنى' ? 'selected' : '' }}>أرض خام</option>
                <option alue="عقار قائم" {{ old('name_ar', $opportunity->name_ar) == 'تجارى' ? 'selected' : '' }}>عقار قائم</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="name_en">التصنيف (بالإنجليزية)</label>
            <select class="form-control" id="name_en" name="name_en" required>
                <option  value="Raw Land" {{ old('name_en', $opportunity->name_en) == 'Raw Land' ? 'selected' : '' }}>  Raw_Land</option>
                <option alue="Existing Property  " {{ old('name_en', $opportunity->name_en) == 'Existing Property' ? 'selected' : '' }}> Existing_Property  </option>
            </select>
        </div>




        @for ($i = 1; $i <= 4; $i++)
                <div class="mb-3">
                    <label for="image{{ $i }}" class="form-label">الصورة {{ $i }}</label>
                    <input type="file" class="form-control" id="image{{ $i }}" name="image{{ $i }}">
                    @if($opportunity->{'image'.$i})
                        <small>الملف الحالي: {{ $opportunity->{'image'.$i} }}</small>
                    @endif
                </div>
            @endfor





        <div class="mb-3">
            <label for="location_ar" class="form-label">الموقع (بالعربية)</label>
            <textarea class="form-control" id="location_ar" name="location_ar" rows="3" required>{{ old('location_ar', $opportunity->getTranslation('location', 'ar')) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="location_en" class="form-label">الموقع (بالإنجليزية)</label>
            <textarea class="form-control" id="location_en" name="location_en" rows="3" required>{{ old('location_en', $opportunity->getTranslation('location', 'en')) }}</textarea>
        </div>
        <div class="form-group mb-3">
            <label for="total_price">السعر الإجمالي</label>
            <input type="number" name="total_price" class="form-control" value="{{ old('total_price', $opportunity->total_price) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="opportunity_price">سعر الفرصة</label>
            <input type="number" name="opportunity_price" class="form-control" value="{{ old('opportunity_price', $opportunity->opportunity_price) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="percent_number">النسبة المئوية</label>
            <input type="number" name="percent_number" class="form-control" value="{{ old('percent_number', $opportunity->percent_number) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="number_time">مدة الفرصة</label>
            <input name="number_time" class="form-control" value="{{ old('number_time', $opportunity->number_time) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="opportunity_count">عدد الفرص</label>
            <input type="number" name="opportunity_count" class="form-control" value="{{ old('opportunity_count', $opportunity->opportunity_count) }}" required>
        </div>

        <div class="mb-3">
            <label for="description_ar" class="form-label">الوصف (بالعربية)</label>
            <textarea class="form-control" id="description_ar" name="description_ar" rows="3" required>{{ old('description_ar', $opportunity->getTranslation('description', 'ar')) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="description_en" class="form-label">الوصف (بالإنجليزية)</label>
            <textarea class="form-control" id="description_en" name="description_en" rows="3" required>{{ old('description_en', $opportunity->getTranslation('description', 'en')) }}</textarea>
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
