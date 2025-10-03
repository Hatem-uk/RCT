@extends('layouts.app')

@section('content')
    <div class="container mt-5" dir="rtl" style="text-align: right;">
        <h1 class="mb-4">تعديل البيانات</h1>

        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('alert.title') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('all-app-data.update', $appData->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- الاسم بالعربي -->
                <x-inputs.group class="col-sm-12">
                    <x-inputs.text
                        name="name_ar"
                        label="الاسم (بالعربية)"
                        :value="old('name_ar', $appData->getTranslation('name', 'ar'))"
                        placeholder="الاسم (بالعربية)"
                        required
                    ></x-inputs.text>
                </x-inputs.group>

                <!-- الاسم بالانجليزي -->
                <x-inputs.group class="col-sm-12">
                    <x-inputs.text
                        name="name_en"
                        label="الاسم (بالإنجليزية)"
                        :value="old('name_en', $appData->getTranslation('name', 'en'))"
                        placeholder="الاسم (بالإنجليزية)"
                        required
                    ></x-inputs.text>
                </x-inputs.group>

                <!-- الصورة -->
                <x-inputs.group class="col-sm-12">
                    <div x-data="imageViewer('{{ $appData->image ? asset($appData->image) : '' }}')">
                        <x-inputs.partials.label
                            name="image"
                            label="صورة"
                        ></x-inputs.partials.label>
                        <br />

                        <!-- Show the image -->
                        <template x-if="imageUrl">
                            <img
                                :src="imageUrl"
                                class="object-cover rounded border border-gray-200"
                                style="width: 100px; height: 100px;"
                            />
                        </template>

                        <!-- Show the gray box when image is not available -->
                        <template x-if="!imageUrl">
                            <div
                                class="border rounded border-gray-200 bg-gray-100"
                                style="width: 100px; height: 100px;"
                            ></div>
                        </template>

                        <div class="mt-2">
                            <input
                                type="file"
                                name="image"
                                id="image"
                                @change="fileChosen"
                            />
                        </div>

                        @error('image') @include('components.inputs.partials.error') @enderror
                    </div>
                </x-inputs.group>

                <!-- الشروط بالعربي -->
                <x-inputs.group class="col-sm-12">
                    <x-inputs.textarea
                        name="terms_ar"
                        label="الشروط (بالعربية)"
                        required
                    >{{ old('terms_ar', $appData->getTranslation('terms', 'ar')) }}</x-inputs.textarea>
                </x-inputs.group>

                <!-- الشروط بالانجليزي -->
                <x-inputs.group class="col-sm-12">
                    <x-inputs.textarea
                        name="terms_en"
                        label="الشروط (بالإنجليزية)"
                        required
                    >{{ old('terms_en', $appData->getTranslation('terms', 'en')) }}</x-inputs.textarea>
                </x-inputs.group>
            </div>

            <!-- زر التحديث -->
            <button type="submit" class="btn btn-primary">تحديث</button>
            <a href="{{ route('all-app-data.index') }}" class="btn btn-secondary">العودة</a>
        </form>
    </div>

    <script>
        // Image Viewer Alpine.js Component
        function imageViewer(initialImageUrl = '') {
            return {
                imageUrl: initialImageUrl,
                fileChosen(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.imageUrl = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                },
            };
        }
    </script>
@endsection
