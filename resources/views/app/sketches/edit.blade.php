@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('sketches.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                تعديل المخطط
            </h4>

            <x-form
                method="PUT"
                action="{{ route('sketches.update', $sketch->id) }}"
                class="mt-4"
                enctype="multipart/form-data"
            >
                <div class="row">
                    <!-- Name -->
                       <!-- Arabic Name -->
                       <div class="mb-3 col-sm-12">
                        <label for="name_ar" class="form-label">الاسم (بالعربية)</label>
                        <textarea
                            class="form-control"
                            id="name_ar"
                            name="name_ar"
                            rows="3"
                            required
                        >{{ old('name_ar', $sketch->getTranslation('name', 'ar') ?? '') }}</textarea>
                    </div>

                    <!-- English Name -->
                    <div class="mb-3 col-sm-12">
                        <label for="name_en" class="form-label">الاسم (بالإنجليزية)</label>
                        <textarea
                            class="form-control"
                            id="name_en"
                            name="name_en"
                            rows="3"
                            required
                        >{{ old('name_en', $sketch->getTranslation('name', 'en') ?? '') }}</textarea>
                    </div>

   <!-- Arabic Description -->
   <div class="mb-3 col-sm-12">
    <label for="description_ar" class="form-label">الوصف (بالعربية)</label>
    <textarea
        class="form-control"
        id="description_ar"
        name="description_ar"
        rows="3"
        required
    >{{ old('description_ar', $sketch->getTranslation('description', 'ar') ?? '') }}</textarea>
</div>

<!-- English Description -->
<div class="mb-3 col-sm-12">
    <label for="description_en" class="form-label">الوصف (بالإنجليزية)</label>
    <textarea
        class="form-control"
        id="description_en"
        name="description_en"
        rows="3"
        required
    >{{ old('description_en', $sketch->getTranslation('description', 'en') ?? '') }}</textarea>
</div>

                    <!-- Price -->
                    <div class="mb-3 col-sm-12">
                        <label for="price" class="form-label">السعر</label>
                        <input
                            type="number"
                            step="0.01"
                            class="form-control"
                            id="price"
                            name="price"
                            value="{{ old('price', $sketch->price) }}"
                            required
                        />
                    </div>

                    <!-- Main Image -->
                    <div class="mb-3 col-sm-12">
                        <label for="image" class="form-label">الصورة الرئيسية</label>
                        <div
                            x-data="imageViewer('{{ $sketch->image ? asset($sketch->image) : '' }}')"
                        >
                            <template x-if="imageUrl">
                                <img
                                    :src="imageUrl"
                                    class="img-thumbnail mb-2"
                                    style="width: 100px; height: 100px;"
                                />
                            </template>
                            <template x-if="!imageUrl">
                                <div
                                    class="border rounded bg-light text-center"
                                    style="width: 100px; height: 100px;"
                                >
                                    <span class="text-muted">لا توجد صورة</span>
                                </div>
                            </template>
                            <input
                                type="file"
                                class="form-control"
                                id="image"
                                name="image"
                                @change="fileChosen"
                                accept="image/*"
                            />
                            <small>الملف الحالي: {{ $sketch->image }}</small>
                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Additional Images -->
                    @foreach(['image1', 'image2', 'image3'] as $imageField)
                    <div class="mb-3 col-sm-12">
                        <label for="{{ $imageField }}" class="form-label">صورة إضافية {{ substr($imageField, -1) }}</label>
                        <input
                            type="file"
                            class="form-control"
                            id="{{ $imageField }}"
                            name="{{ $imageField }}"
                            accept="image/*"
                        />
                        <small>الملف الحالي: {{ $sketch->{$imageField} }}</small>
                        @error($imageField)
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    @endforeach

                </div>

                <!-- Action Buttons -->
                <div class="mt-4">
                    <a href="{{ route('sketches.index') }}" class="btn btn-light">
                        <i class="icon ion-md-return-left text-primary"></i>
                        العودة
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="icon ion-md-save"></i>
                        حفظ التعديلات
                    </button>
                </div>
            </x-form>
        </div>
    </div>
</div>
@endsection
