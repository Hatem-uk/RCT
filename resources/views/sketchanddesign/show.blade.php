<!-- resources/views/sketchanddesign/show.blade.php -->
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Sketch and Design Details</h1>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Order Number: {{ $sketchAndDesign->orderNumber }}</h5>
                <p class="card-text">Description: {{ $sketchAndDesign->description }}</p>
                <p class="card-text">Status: {{ $sketchAndDesign->status }}</p>
                <p class="card-text">Design ID: {{ $sketchAndDesign->design_id }}</p>
                <p class="card-text">User: {{ $sketchAndDesign->user->name }}</p>

                <a href="{{ route('sketchanddesign.edit', $sketchAndDesign->id) }}" class="btn btn-warning">Edit</a>

                <form action="{{ route('sketchanddesign.destroy', $sketchAndDesign->id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </div>
        </div>

        <a href="{{ route('sketchanddesign.index') }}" class="btn btn-secondary mt-3">Back to List</a>
    </div>
@endsection
