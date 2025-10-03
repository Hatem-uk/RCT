@extends('layouts.app')

@section('content')
    <div class="container">
        <h1><i class="icon ion-md-eye"></i> تفاصيل العنصر المفضل</h1>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="icon ion-md-list-box"></i> رقم الطلب: {{ $preferable->orderNumber }}</h5>
                <p class="card-text"><i class="icon ion-md-information-circle"></i> الوصف: {{ $preferable->description }}</p>
                <p class="card-text"><i class="icon ion-md-person"></i> المستخدم: {{ $preferable->user_id }}</p>

                @if($preferable->file)
                    <a href="{{ asset($preferable->file) }}" target="_blank" class="btn btn-primary">
                        <i class="icon ion-md-paper"></i> عرض الملف
                    </a>
                @else
                    <p>لا يوجد ملف محمل.</p>
                @endif

                <a href="{{ route('preferables.edit', $preferable->id) }}" class="btn btn-warning">
                    <i class="icon ion-md-create"></i> تعديل
                </a>

                <form action="{{ route('preferables.destroy', $preferable->id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('هل أنت متأكد؟')">
                        <i class="icon ion-md-trash"></i> حذف
                    </button>
                </form>
            </div>
        </div>

        <a href="{{ route('preferables.index') }}" class="btn btn-secondary mt-3">
            <i class="icon ion-md-arrow-back"></i> العودة إلى القائمة
        </a>
    </div>
@endsection
