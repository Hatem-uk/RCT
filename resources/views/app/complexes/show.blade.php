@extends('layouts.app')

@section('content')
<div class="container">
    <h2>عرض تفاصيل العمارة</h2>
    <div class="card mb-3">
        <div class="card-header">
            <h4>معلومات العمارة</h4>
        </div>
        <div class="card-body">
    
            <div class="row mb-3">
                <div class="col-md-4"><strong>رقم  :</strong></div>
                <div class="col-md-8">{{ $building->id }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>      مساحة الدور الاول :</strong></div>
                <div class="col-md-8">{{ $building->first_percentage }}%</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong> مساحة الادوار المتكرره  :</strong></div>
                <div class="col-md-8">{{ $building->second_percentage }}%</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong> مساحة الملحق  :</strong></div>
                <div class="col-md-8">{{ $building->last_percentage }}%</div>
            </div>
             
        </div>
    </div>

    <!-- Action buttons for edit and delete -->
    <div class="d-flex justify-content-end">
        <!-- Edit Button -->
        <a href="{{ route('complexes.edit', $building->id) }}" class="btn btn-warning mx-2">
            <i class="fas fa-edit"></i> تعديل
        </a>

        <!-- Delete Button -->
       
    </div>
</div>
@endsection
