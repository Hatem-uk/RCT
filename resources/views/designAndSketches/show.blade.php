@extends('layouts.app')

@section('content')
    <h1 class="my-4">Design And Sketch Details</h1>

    <p><strong>ID:</strong> {{ $designAndSketch->id }}</p>
    <p><strong>Description:</strong> {{ $designAndSketch->description }}</p>
    <p><strong>Order Number:</strong> {{ $designAndSketch->orderNumber }}</p>
    <p><strong>Status:</strong> {{ ucfirst($designAndSketch->status) }}</p>
    <p><strong>User:</strong> {{ $designAndSketch->user->name ?? 'N/A' }}</p> <!-- Display the user’s name -->

    <a href="{{ route('designAndSketches.index') }}" class="btn btn-secondary">Back to List</a>
@endsection
