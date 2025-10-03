@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">{{ $Intellectual_policy->title }}</h1>

    <!-- Card displaying the description -->
    <div class="card mb-4">
        <p class="card-text">{{ $Intellectual_policy->description }}</p>
    </div>

    <!-- Action buttons: Back, Edit, Delete -->
    <div class="d-flex justify-content-start mt-3">
        <a href="{{ route('Intellectual_policy.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left"></i> العودة إلى القائمة
        </a>
        <a href="{{ route('Intellectual_policy.edit', $Intellectual_policy->id) }}" class="btn btn-info me-2">
            <i class="fas fa-edit"></i> تعديل
        </a>

        <!-- Delete Form -->
        <form action="{{ route('Intellectual_policy.destroy', $Intellectual_policy->id) }}" method="POST" class="d-inline-block">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash-alt"></i> حذف
            </button>
        </form>
    </div>
</div>

<!-- Include Font Awesome for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection
