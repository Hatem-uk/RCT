@extends('layouts.app')

@section('content')
<div class="container">
    <h2>
        إدارة نسب العمائر  
    </h2>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>رقم</th>
                <th>    مساحة الدور الاول 
</th>
                <th> مساحة الادوار المتكرره  </th>
                <th> مساحة الملحق  </th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($buildings->sortByDesc('created_at') as $building)
                <tr>
                    <td>{{ $building->id }}</td>
                    <td>{{ $building->first_percentage }}%</td>
                    <td>{{ $building->second_percentage }}%</td>
                    <td>{{ $building->last_percentage }}%</td>
                    <td>
                        <!-- زر عرض التفاصيل -->
                        <a href="{{ route('complexes.show', $building->id) }}" class="btn btn-info btn-sm" title="عرض التفاصيل">
                            <i class="fas fa-eye"></i>
                        </a>

                        <!-- زر تعديل -->
                        <a href="{{ route('complexes.edit', $building->id) }}" class="btn btn-warning btn-sm" title="تعديل">
                            <i class="fas fa-edit"></i>
                        </a>


                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
