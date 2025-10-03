@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('builds.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                إضافة بناء
            </h4>

            <x-form
                method="POST"
                action="{{ route('builds.store') }}"
                class="mt-4"
            >
                @include('app.builds.form-inputs')

                <div class="mt-4">
                    <a href="{{ route('builds.index') }}" class="btn btn-light">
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
