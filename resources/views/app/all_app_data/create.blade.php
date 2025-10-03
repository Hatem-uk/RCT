@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('all-app-data.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                إنشاء بيانات التطبيق
            </h4>

            <x-form
                method="POST"
                action="{{ route('all-app-data.store') }}"
                has-files
                class="mt-4"
            >
                @include('app.all_app_data.form-inputs')

                <div class="mt-4">
                    <a
                        href="{{ route('all-app-data.index') }}"
                        class="btn btn-light"
                    >
                        <i class="icon ion-md-return-left text-primary"></i>
                        العودة
                    </a>

                    <button type="submit" class="btn btn-primary float-right">
                        <i class="icon ion-md-save"></i>
                        إنشاء
                    </button>
                </div>
            </x-form>
        </div>
    </div>
</div>
@endsection
