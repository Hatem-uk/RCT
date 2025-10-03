@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h1>المنازل المعلقة</h1>
        

        <div class="table-responsive">
            <table class="table  ">
                <thead class=" ">
                    <tr>
                        <th>ID</th>
                        <th>اسم المدينة</th>
                        <th>اسم الحي</th>
                        <th>السعر</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($houses as $house)
                        <tr>
                            <td>{{ $house->id }}</td>
                            <td>{{ $house->city_name }}</td>
                            <td>{{ $house->district_name }}</td>
                            <td>${{ number_format($house->price, 2) }}</td>
                            <td>{{ $house->status }}</td>
                            <td>
                                <a href="{{ route('houses.show', $house->id) }}" class="btn btn-primary btn-sm mb-1">عرض</a>
                                <form action="{{ route('houses.approve', $house->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">موافقة</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">لا توجد منازل معلقة للعرض</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3">رجوع</a> <!-- Back button -->

        </div>
    </div>

    <style>
       
        .table th, .table td {
            text-align: right; /* Right-align text for RTL */
        }

        .btn {
            margin: 2px; /* Add margin for better spacing */
        }

        .table {
            border-radius: 0.5rem; /* Rounded corners */
            overflow: hidden; /* To clip corners */
        }
    </style>
@endsection
