@extends('layouts.app')

@section('content')
<div class="container rtl">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('floors.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                تفاصيل الطابق
            </h4>

            <div class="mt-4">
                <div class="mb-4">
                    <h5>الاسم</h5>
                    <span>{{ $floor->name ?? '-' }}</span>
                </div>
                <div class="mb-4">
                    <h5>الحجم</h5>
                    <span>{{ $floor->size ?? '-' }}</span>
                </div>
                <div class="mb-4">
                    <h5>المبنى</h5>
                    <span>{{ optional($floor->build)->name ?? '-' }}</span>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('floors.index') }}" class="btn btn-light">
                    <i class="icon ion-md-return-left"></i>
                    العودة
                </a>

                 <a href="{{ route('floors.create') }}" class="btn btn-light">
                    <i class="icon ion-md-add"></i> إضافة طابق
                </a>
             </div>
        </div>
    </div>
</div>
@endsection
