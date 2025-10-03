@extends('layouts.app')

@section('content')
    <h1 class="my-4">Edit Design And Sketch</h1>

    <form method="POST" action="{{ route('designAndSketches.update', $designAndSketch->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" name="description" class="form-control" id="description" value="{{ $designAndSketch->description }}" required>
        </div>

        <div class="mb-3">
            <label for="orderNumber" class="form-label">Order Number</label>
            <input type="number" name="orderNumber" class="form-control" id="orderNumber" value="{{ $designAndSketch->orderNumber }}" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="pending" {{ $designAndSketch->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ $designAndSketch->status == 'approved' ? 'selected' : '' }}>Approved</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('designAndSketches.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
