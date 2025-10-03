@extends('layouts.app')

@section('content')
<div class="container">
    <h2>إضافة عماره جديد</h2>
    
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

    <form action="{{ route('complexes.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label for="first_percentage" class="form-label">النسبة الأولى (%)</label>
            <input type="number" class="form-control" id="first_percentage" name="first_percentage" required>
        </div>

        <div class="mb-3">
            <label for="second_percentage" class="form-label">النسبة الثانية (%)</label>
            <input type="number" class="form-control" id="second_percentage" name="second_percentage" required>
        </div>

        <div class="mb-3">
            <label for="last_percentage" class="form-label">النسبة الأخيرة (%)</label>
            <input type="number" class="form-control" id="last_percentage" name="last_percentage" required>
        </div>

        <button type="submit" class="btn btn-primary">إضافة  </button>
        <a href="{{ route('complexes.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
</div>
@endsection
