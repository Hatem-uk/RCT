@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('builds.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                تفاصيل البناء
            </h4>

            <div class="mt-4">
                <div class="mb-4">
                    <h5>الاسم</h5>
                    <span>{{ $build->name ?? '-' }}</span>
                </div>
                <div class="mb-4">
                    <h5>السعر</h5>
                    <span>{{ $build->price ?? '-' }}</span>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('builds.index') }}" class="btn btn-light">
                    <i class="icon ion-md-return-left"></i>
                    العودة
                </a>

                 <a href="{{ route('builds.create') }}" class="btn btn-light">
                    <i class="icon ion-md-add"></i> إضافة
                </a>
             </div>
        </div>
    </div>

     <div class="card mt-4">
        <div class="card-body">
            <h4 class="card-title w-100 mb-2">الأدوار</h4>

            <livewire:build-floors-detail :build="$build" />
        </div>
    </div>
 </div>
@endsection
