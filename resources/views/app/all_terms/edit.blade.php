@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('all-terms.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                تعديل الشروط العامة
            </h4>

            <x-form
            method="PUT"
            action="{{ route('all-terms.update', $terms->id) }}"
            class="mt-4"
        >

        <div class="mb-3">
            <label for="terms_ar" class="form-label">الوصف (بالعربية)</label>
            <textarea class="form-control" id="terms_ar" name="terms_ar" rows="3" required>{{ old('terms_ar', $terms->getTranslation('terms', 'ar')) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="terms_en" class="form-label">الوصف (بالإنجليزية)</label>
            <textarea class="form-control" id="terms_en" name="terms_en" rows="3" required>{{ old('terms_en', $terms->getTranslation('terms', 'en')) }}</textarea>
        </div>
   
                <div class="mt-4">
                    <a href="{{ route('all-terms.index') }}" class="btn btn-light">
                        <i class="icon ion-md-return-left text-primary"></i>
                        العودة
                    </a>

                    <button type="submit" class="btn btn-primary float-right">
                        <i class="icon ion-md-save"></i>
                        حفظ
                    </button>
                </div>
            </x-form>
        </div>
    </div>
</div>
@endsection
