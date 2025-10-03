@extends('layouts.app')


@section('content')
    <h1 class="my-4">Design and Sketches</h1>

    <a href="{{ route('designAndSketches.create') }}" class="btn btn-primary mb-3">Create New Design and Sketch</a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Description</th>
                <th>Order Number</th>
                <th>Status</th>
                <th>User</th> <!-- New Column for User -->
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($designAndSketches as $designAndSketch)
                <tr>
                    <td>{{ $designAndSketch->id }}</td>
                    <td>{{ $designAndSketch->description }}</td>
                    <td>{{ $designAndSketch->orderNumber }}</td>
                    <td>{{ ucfirst($designAndSketch->status) }}</td>
                    <td>{{ $designAndSketch->user->name ?? 'N/A' }}</td> <!-- Display user name -->
                    <td>
                        <a href="{{ route('designAndSketches.show', $designAndSketch->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('designAndSketches.edit', $designAndSketch->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('designAndSketches.destroy', $designAndSketch->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
