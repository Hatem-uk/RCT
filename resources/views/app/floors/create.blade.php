@extends('layouts.app')

@section('content')
<div class="container rtl">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('floors.index') }}" class="ml-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                إنشاء طابق
            </h4>

            <x-form
                method="POST"
                action="{{ route('floors.store') }}"
                class="mt-4"
            >
                @include('app.floors.form-inputs')

                <div class="mt-4">
                    <a href="{{ route('floors.index') }}" class="btn btn-light">
                        <i class="icon ion-md-return-right text-primary"></i>
                        العودة
                    </a>

                    <button type="submit" class="btn btn-primary float-left">
                        <i class="icon ion-md-save"></i>
                        حفظ
                    </button>
                </div>
            </x-form>
        </div>
    </div>
</div>
@endsection
