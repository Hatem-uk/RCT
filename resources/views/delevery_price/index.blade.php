@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">قائمة أسعار التوصيل</h2>

    <a href="{{ route('delevery_price.create') }}" class="btn btn-primary mb-3">إضافة سعر توصيل جديد</a>

    <form method="GET" action="{{ route('delevery_price.index') }}" class="mb-3">
        <input type="text" name="search" class="form-control w-25 d-inline" placeholder="بحث..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-dark">بحث</button>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>الرقم</th>
                <th>الاسم</th>
                <th>السعر</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($deleveryPrices as $price)
                <tr>
                    <td>{{ $price->id }}</td>
                    <td>{{ $price->name }}</td>
                    <td>{{ $price->price }} ريال</td>
                    <td>
                   <a href="{{ route('delevery_price.edit', $price) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>

                            </a>
                            <form action="{{ route('delevery_price.destroy', $price) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">
                                    <i class="fas fa-trash-alt"></i>

                                </button>
                            </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $deleveryPrices->links() }}
</div>
@endsection
