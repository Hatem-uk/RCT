<!-- resources/views/preferables/index.blade.php -->
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1><i class="icon ion-md-list"></i> قائمة العناصر المفضلة</h1>
        <a href="{{ route('preferables.create') }}" class="btn btn-primary mb-3">
            <i class="icon ion-md-add"></i> إنشاء رسم أو تصميم جديد
        </a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th><i class="icon ion-md-code"></i> معرّف العنصر المفضل</th> <!-- Preferable ID -->
                    <th><i class="icon ion-md-information-circle"></i> الوصف</th>
                    <th><i class="icon ion-md-list-box"></i> رقم الطلب</th>
                    <th><i class="icon ion-md-person"></i> المستخدم</th>
                    <th><i class="icon ion-md-paper"></i> الملف</th>
                    <th><i class="icon ion-md-cog"></i> الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($preferables as $preferable)
                    <tr>
                        <td>{{ $preferable->id }}</td> <!-- Preferable ID -->
                        <td>{{ $preferable->description }}</td>
                        <td>{{ $preferable->orderNumber }}</td>
                        <td>{{ $preferable->user_id }}</td>
                        <td>
                            @if($preferable->file)
                                <a href="{{ asset($preferable->file) }}" target="_blank">
                                    <i class="icon ion-md-eye"></i> عرض الملف
                                </a>
                            @else
                                <span>لا يوجد ملف</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('preferables.show', $preferable->id) }}" class="btn btn-info">
                                <i class="icon ion-md-eye"></i> 
                            </a>
                            <a href="{{ route('preferables.edit', $preferable->id) }}" class="btn btn-warning">
                                <i class="icon ion-md-create"></i>  
                            </a>
                            <form action="{{ route('preferables.destroy', $preferable->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('هل أنت متأكد؟')">
                                    <i class="icon ion-md-trash"></i> 
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $preferables->links() }}
    </div>
@endsection
