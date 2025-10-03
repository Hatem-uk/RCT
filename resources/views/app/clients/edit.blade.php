@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('clients.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                تعديل بيانات العميل
            </h4>

            <x-form
                method="PUT"
                action="{{ route('clients.update', $client->id ?? '') }}"
                class="mt-4"
                enctype="multipart/form-data"
            >
                <div class="row">
                    <!-- Arabic Name -->
                    <div class="mb-3 col-sm-12">
                        <label for="name_ar" class="form-label">الاسم بالعربية</label>
                        <input
                            type="text"
                            class="form-control"
                            id="name_ar"
                            name="name_ar"
                            value="{{ old('name_ar', $client->getTranslation('name', 'ar') ?? '') }}"
                            placeholder="الاسم بالعربية"
                            required
                        />
                    </div>

                    <!-- English Name -->
                    <div class="mb-3 col-sm-12">
                        <label for="name_en" class="form-label">الاسم بالإنجليزية</label>
                        <input
                            type="text"
                            class="form-control"
                            id="name_en"
                            name="name_en"
                            value="{{ old('name_en', $client->getTranslation('name', 'en') ?? '') }}"
                            placeholder="الاسم بالإنجليزية"
                            required
                        />
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-3 col-sm-12">
                        <label for="image" class="form-label">الصورة</label>
                        <div
                            x-data="imageViewer('{{ $client->image ?? '' ? asset($client->image) : '' }}')"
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
                            />
                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Arabic Description -->
                    <div class="mb-3 col-sm-12">
                        <label for="description_ar" class="form-label">الوصف بالعربية</label>
                        <textarea
                            class="form-control"
                            id="description_ar"
                            name="description_ar"
                            rows="3"
                            required
                        >{{ old('description_ar', $client->getTranslation('description', 'ar') ?? '') }}</textarea>
                    </div>

                    <!-- English Description -->
                    <div class="mb-3 col-sm-12">
                        <label for="description_en" class="form-label">الوصف بالإنجليزية</label>
                        <textarea
                            class="form-control"
                            id="description_en"
                            name="description_en"
                            rows="3"
                            required
                        >{{ old('description_en', $client->getTranslation('description', 'en') ?? '') }}</textarea>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-4">
                    <a href="{{ route('clients.index') }}" class="btn btn-light">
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
