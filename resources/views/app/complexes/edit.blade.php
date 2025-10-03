@extends('layouts.app')

@section('content')
<div class="container">
    <h2>تعديل معلومات المبنى</h2>
    
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<form action="{{ route('complexes.update', $building->id) }}" method="POST">
    @csrf
    @method('PUT')
        <div class="mb-3">
            <label for="first_percentage" class="form-label">   مساحة الدور الاول  (%)</label>
            <input   class="form-control" id="first_percentage" name="first_percentage" value="{{ $building->first_percentage }}" required>
        </div>

        <div class="mb-3">
            <label for="second_percentage" class="form-label"> مساحة الأدوار المتكررة   (%)</label>
            <input   class="form-control" id="second_percentage" name="second_percentage" value="{{ $building->second_percentage }}" required>
        </div>

        <div class="mb-3">
            <label for="last_percentage" class="form-label"> مساحة الملحق   (%)</label>
            <input   class="form-control" id="last_percentage" name="last_percentage" value="{{ $building->last_percentage }}" required>
        </div>

        <button type="submit" class="btn btn-primary">تحديث المبنى</button>
        <a href="{{ route('complexes.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
