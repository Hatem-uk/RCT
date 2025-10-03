@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('all-terms.index') }}" class="mr-4">
                    <i class="icon ion-md-arrow-back"></i>
                </a>
                تفاصيل الشرط
            </h4>

            <div class="mt-4">
                <div class="mb-4">
                    <h5>الشروط</h5>
                    <span>{{ $terms->terms ?? '-' }}</span>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('all-terms.index') }}" class="btn btn-light">
                    <i class="icon ion-md-return-left"></i>
                    العودة
                </a>

                 <a href="{{ route('all-terms.create') }}" class="btn btn-light">
                    <i class="icon ion-md-add"></i> إضافة شرط جديد
                </a>
             </div>
        </div>
    </div>
</div>
@endsection
