@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Alert for Success or Error -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card mt-4">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('orders.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                تعديل الطلب
            </h4>

            <!-- Form Styling -->
            <x-form
                method="PUT"
                action="{{ route('orders.update', $order) }}"
                has-files
                class="mt-4"
            >
                @include('app.orders.form-inputs')

                <div class="mt-4 d-flex justify-content-between">
                    <a href="{{ route('orders.index') }}" class="btn btn-light">
                        <i class="icon ion-md-return-left text-primary"></i>
                        رجوع
                    </a>

                    <a href="{{ route('orders.create') }}" class="btn btn-light">
                        <i class="icon ion-md-add text-primary"></i>
                        إنشاء طلب جديد
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="icon ion-md-save"></i>
                        تحديث
                    </button>
                </div>
            </x-form>
        </div>
    </div>
</div>
@endsection
