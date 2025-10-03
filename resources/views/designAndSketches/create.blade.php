@extends('layouts.app')

@section('content')
    <h1 class="my-4">Create Design And Sketch</h1>

    <form method="POST" action="{{ route('designAndSketches.store') }}">
        @csrf

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" name="description" class="form-control" id="description" required>
        </div>

        <div class="mb-3">
            <label for="orderNumber" class="form-label">Order Number</label>
            <input type="number" name="orderNumber" class="form-control" id="orderNumber" required>
        </div>

        <button type="submit" class="btn btn-success">Submit</button>
        <a href="{{ route('designAndSketches.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
