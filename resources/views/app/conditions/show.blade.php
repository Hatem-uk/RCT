@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('conditions.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                عرض الشرط
            </h4>

            <div class="mt-4">
                <div class="mb-4">
                    <h5>الشرط</h5>
                    <span>{{ $condition->condition ?? '-' }}</span>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('conditions.index') }}" class="btn btn-light">
                    <i class="icon ion-md-return-left"></i>
                    العودة
                </a>

                 <a href="{{ route('conditions.create') }}" class="btn btn-light">
                    <i class="icon ion-md-add"></i> إنشاء جديد
                </a>
             </div>
        </div>
    </div>
</div>
@endsection
