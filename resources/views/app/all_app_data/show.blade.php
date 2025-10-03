@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('all-app-data.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                تفاصيل بيانات التطبيق
            </h4>

            <div class="mt-4">
                <div class="mb-4">
                    <h5>الاسم</h5>
                    <span>{{ $appData->name ?? '-' }}</span>
                </div>
                <div class="mb-4">
                    <h5>الصورة</h5>
                    <x-partials.thumbnail
                        src="{{ $appData->image ? \asset($appData->image) : '' }}"
                        size="150"
                    />
                </div>
                <div class="mb-4">
                    <h5>الشروط</h5>
                    <span>{{ $appData->terms ?? '-' }}</span>
                </div>
            </div>

            <div class="mt-4">
                <a
                    href="{{ route('all-app-data.index') }}"
                    class="btn btn-light"
                >
                    <i class="icon ion-md-return-left"></i>
                    العودة
                </a>

                 <a
                    href="{{ route('all-app-data.create') }}"
                    class="btn btn-light"
                >
                    <i class="icon ion-md-add"></i> إنشاء
                </a>
             </div>
        </div>
    </div>
</div>
@endsection
