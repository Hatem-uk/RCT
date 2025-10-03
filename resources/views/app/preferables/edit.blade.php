@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('preferables.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                تعديل العنصر المفضل
            </h4>

            <x-form
                method="PUT"
                action="{{ route('preferables.update', $preferable) }}"
                has-files
                class="mt-4"
            >
                @include('app.preferables.form-inputs')

                <div class="mt-4">
                    <a
                        href="{{ route('preferables.index') }}"
                        class="btn btn-light"
                    >
                        <i class="icon ion-md-return-left text-primary"></i>
                        العودة
                    </a>

                    <a
                        href="{{ route('preferables.create') }}"
                        class="btn btn-light"
                    >
                        <i class="icon ion-md-add text-primary"></i>
                        إضافة عنصر مفضل
                    </a>

                    <button type="submit" class="btn btn-primary float-right">
                        <i class="icon ion-md-save"></i>
                        حفظ التغييرات
                    </button>
                </div>
            </x-form>
        </div>
    </div>
</div>
@endsection
