@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('clients.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                إضافة عميل
            </h4>

            <x-form
                method="POST"
                action="{{ route('clients.store') }}"
                has-files
                class="mt-4"
            >
                @include('app.clients.form-inputs')

                <div class="mt-4">
                    <a
                        href="{{ route('clients.index') }}"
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
