@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">تفاصيل السعر</h4>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <label class="col-sm-2 fw-bold">الاسم:</label>
                <div class="col-sm-10">{{ $DeleveryPrice->name }}</div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 fw-bold">السعر:</label>
                <div class="col-sm-10">{{ number_format($DeleveryPrice->price, 2) }} ريال</div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('DeleveryPrice.index') }}" class="btn btn-secondary">رجوع</a>
            <a href="{{ route('DeleveryPrice.edit', $DeleveryPrice->id) }}" class="btn btn-primary">تعديل</a>
        </div>
    </div>
</div>
@endsection
