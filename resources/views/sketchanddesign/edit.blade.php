<!-- resources/views/sketchanddesign/edit.blade.php -->
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Edit Sketch and Design</h1>

        <form action="{{ route('sketchanddesign.update', $sketchAndDesign->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="description">Description</label>
                <input type="text" name="description" class="form-control" id="description" value="{{ old('description', $sketchAndDesign->description) }}" required>
            </div>

            <div class="form-group">
                <label for="orderNumber">Order Number</label>
                <input type="text" name="orderNumber" class="form-control" id="orderNumber" value="{{ old('orderNumber', $sketchAndDesign->orderNumber) }}" required>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" class="form-control" id="status" required>
                    <option value="pending" {{ $sketchAndDesign->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $sketchAndDesign->status == 'approved' ? 'selected' : '' }}>Approved</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>

        <a href="{{ route('sketchanddesign.index') }}" class="btn btn-secondary mt-3">Back to List</a>
    </div>
@endsection
