@extends('layouts.app')

@section('content')
<div class="container rtl">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('floors.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                تعديل الطابق
            </h4>

            <x-form
                method="PUT"
                action="{{ route('floors.update', $floor) }}"
                class="mt-4"
            >
            @php $editing = isset($floor) @endphp

            <div class="row">
               <!-- الاسم بالعربي -->
               <x-inputs.group class="col-sm-12">
                <x-inputs.text
                    name="name_ar"
                    label="الاسم (بالعربية)"
                    :value="old('name_ar', $floor->getTranslation('name', 'ar'))"
                    placeholder="الاسم (بالعربية)"
                    required
                ></x-inputs.text>
            </x-inputs.group>

            <!-- الاسم بالانجليزي -->
            <x-inputs.group class="col-sm-12">
                <x-inputs.text
                    name="name_en"
                    label="الاسم (بالإنجليزية)"
                    :value="old('name_en', $floor->getTranslation('name', 'en'))"
                    placeholder="الاسم (بالإنجليزية)"
                    required
                ></x-inputs.text>
            </x-inputs.group>
                <x-inputs.group class="col-sm-12">
                    <x-inputs.number
                        name="size"
                        label="الحجم"
                        :value="old('size', ( $floor->size ))"
                         placeholder="الحجم"
                        required
                    ></x-inputs.number>
                </x-inputs.group>


                <x-inputs.group class="col-sm-12">
                    <x-inputs.select name="build_id" label="المبنى" required>
                        @php $selected = old('build_id', ( $floor->build_id)) @endphp
                        <option disabled {{ empty($selected) ? 'selected' : '' }}>يرجى اختيار المبنى</option>
                        @foreach($builds as $value => $label)
                        <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }} >{{ $label }}</option>
                        @endforeach
                    </x-inputs.select>
                </x-inputs.group>

            </div>

                <div class="mt-4">
                    <a href="{{ route('floors.index') }}" class="btn btn-light">
                        <i class="icon ion-md-return-left text-primary"></i>
                        العودة
                    </a>

                    <a
                        href="{{ route('floors.create') }}"
                        class="btn btn-light"
                    >
                        <i class="icon ion-md-add text-primary"></i>
                        إضافة طابق
                    </a>

                    <button type="submit" class="btn btn-primary float-left">
                        <i class="icon ion-md-save"></i>
                        تحديث
                    </button>
                </div>
            </x-form>
        </div>
    </div>
</div>
@endsection
