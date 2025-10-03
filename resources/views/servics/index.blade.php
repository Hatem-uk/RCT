@extends('layouts.app')

@section('content')
<div class="container">
    @if(session('alert'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            {{ session('alert') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>قائمة الخدمات</span>
            <a href="{{ route('services.create') }}" class="btn btn-primary btn-sm">إضافة خدمة جديدة</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>رقم</th>
                        <th>الاسم</th>
                        <th>الوصف</th>
                        <th>السعر</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $key => $service)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $service->name }}</td>
                            <td>{{ $service->description }}</td>
                            <td>{{ $service->price }}</td>
                            <td>
                                <a href="{{ route('services.edit', $service->id) }}" class="btn btn-warning btn-sm">تعديل</a>
                                <a href="{{ route('services.show', $service->id) }}" class="btn btn-info btn-sm">عرض</a>
                                <form action="{{ route('services.destroy', $service->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Include Bootstrap JavaScript for dismissible alerts -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        setTimeout(() => {
            $(".alert").alert('close');
        }, 5000); // Alert disappears after 5 seconds
    });
</script>

@endsection
