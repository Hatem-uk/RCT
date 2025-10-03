@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h1 class="mb-4">المنازل المعتمدة</h1>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class=" ">
                    <tr>
                        <th>ID</th>
                        <th>اسم المدينة</th>
                        <th>اسم الحي</th>
                        <th>السعر</th>
                        <th>الحالة</th>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">لا توجد بيانات للعرض</td>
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
        
        .table {
            border-radius: 0.5rem; /* Rounded corners */
            overflow: hidden; /* To clip corners */
        }
    </style>
@endsection
