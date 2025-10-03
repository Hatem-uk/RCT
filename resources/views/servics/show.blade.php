@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">تفاصيل الخدمة</div>
        <div class="card-body">
            <p><strong>الاسم:</strong> {{ $service->name }}</p>
            <p><strong>الوصف:</strong> {{ $service->description }}</p>
            <p><strong>السعر:</strong> {{ $service->price }}</p>
            <a href="{{ route('services.index') }}" class="btn btn-secondary">رجوع</a>
        </div>
    </div>
</div>
@endsection
