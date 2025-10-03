@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Form Schema</h2>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <form action="{{ route('formschema.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="identity" class="form-label">Identity</label>
            <input type="file" class="form-control" id="identity" name="identity">
        </div>

        <div class="mb-3">
            <label for="electronic_instrument" class="form-label">Electronic Instrument</label>
            <input type="file" class="form-control" id="electronic_instrument" name="electronic_instrument">
        </div>

        <div class="mb-3">
            <label for="schema" class="form-label">Schema</label>
            <input   class="form-control" id="schema" name="schema">
        </div>

        <div class="mb-3">
            <label for="city_name" class="form-label">City Name</label>
            <input type="text" class="form-control" id="city_name" name="city_name" required>
        </div>

        <div class="mb-3">
            <label for="district_name" class="form-label">District Name</label>
            <input type="text" class="form-control" id="district_name" name="district_name" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="text" class="form-control" id="price" name="price" required>
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text" class="form-control" id="location" name="location" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-control" id="status" name="status">
                <option value="pending" selected>Pending</option>
                <option value="approve">Approve</option>
                <option value="refused">Refused</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection
