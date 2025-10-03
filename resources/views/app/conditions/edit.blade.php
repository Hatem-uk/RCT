@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('conditions.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i> العودة
                </a>
                تعديل شرط
            </h4>


            <form method="POST" action="{{ route('conditions.update', $condition) }}" class="mt-4">
                @csrf
                @method('PUT')

  

<div class="mb-3">
    <label for="condition_ar" class="form-label">الوصف (بالعربية)</label>
    <textarea class="form-control" id="condition_ar" name="condition_ar" rows="3" required>{{ old('condition_ar', $condition->getTranslation('condition', 'ar')) }}</textarea>
</div>

<div class="mb-3">
    <label for="condition_en" class="form-label">الوصف (بالإنجليزية)</label>
    <textarea class="form-control" id="condition_en" name="condition_en" rows="3" required>{{ old('condition_en', $condition->getTranslation('condition', 'en')) }}</textarea>
</div>


                <div class="mt-4">
                    <a href="{{ route('conditions.index') }}" class="btn btn-light">
                        <i class="icon ion-md-return-left text-primary"></i> العودة
                    </a>

                    <button type="submit" class="btn btn-primary float-right">
                        <i class="icon ion-md-save"></i> حفظ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
