<!-- resources/views/sketch_and_designs/create.blade.php -->
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Create New Sketch or Design</h1>

        <form action="{{ route('sketch_and_designs.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="design_id">Design ID</label>
                <input type="text" name="design_id" class="form-control" value="{{ old('design_id') }}" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="orderNumber">Order Number</label>
                <input type="text" name="orderNumber" class="form-control" value="{{ old('orderNumber') }}" required>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" class="form-control" required>
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Create</button>
            <a href="{{ route('sketch_and_designs.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
@endsection
