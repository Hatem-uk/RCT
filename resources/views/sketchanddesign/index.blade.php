<!-- resources/views/sketch_and_designs/index.blade.php -->
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Sketches and Designs</h1>

        <a href="{{ route('sketchanddesign.create') }}" class="btn btn-primary mb-3">Create New Sketch or Design</a>

        @if($sketchAndDesigns->count())
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Sketch ID</th> <!-- Add Sketch ID column -->
                        <th>Design ID</th>
                        <th>Description</th>
                        <th>Order Number</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sketchAndDesigns as $sketchAndDesign)
                        <tr>
                            <td>{{ $sketchAndDesign->id }}</td> <!-- Display Sketch ID -->
                            <td>{{ $sketchAndDesign->design_id }}</td>
                            <td>{{ $sketchAndDesign->description }}</td>
                            <td>{{ $sketchAndDesign->orderNumber }}</td>
                            <td>{{ $sketchAndDesign->status }}</td>
                            <td>
                                <a href="{{ route('sketchanddesign.show', $sketchAndDesign->id) }}" class="btn btn-info btn-sm">View</a>
                                <a href="{{ route('sketchanddesign.edit', $sketchAndDesign->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('sketchanddesign.destroy', $sketchAndDesign->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @else
            <p>No sketches or designs found.</p>
        @endif
    </div>
@endsection
