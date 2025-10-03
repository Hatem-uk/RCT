@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Schema</h1>

    <form action="{{ route('formschema.update', $schema->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="identity">Identity</label>
            <input type="file" class="form-control" name="identity" id="identity">
        </div>

        <div class="form-group">
            <label for="identity_number">Identity Number</label>
            <input type="text" class="form-control" name="identity_number" value="{{ $schema->identity_number }}">
        </div>

        <div class="form-group">
            <label for="client_birth">Client Birth</label>
            <input type="date" class="form-control" name="client_birth" value="{{ $schema->client_birth }}">
        </div>

        <div class="form-group">
            <label for="electronic_instrument">Electronic Instrument</label>
            <input type="file" class="form-control" name="electronic_instrument" id="electronic_instrument">
        </div>

        <div class="form-group">
            <label for="schema">Schema</label>
            <input type="file" class="form-control" name="schema" id="schema">
        </div>

        <div class="form-group">
            <label for="city_name">City Name</label>
            <input type="text" class="form-control" name="city_name" value="{{ $schema->city_name }}">
        </div>

        <div class="form-group">
            <label for="district_name">District Name</label>
            <input type="text" class="form-control" name="district_name" value="{{ $schema->district_name }}">
        </div>

        <div class="form-group">
            <label for="price">Price</label>
            <input type="text" class="form-control" name="price" value="{{ $schema->price }}">
        </div>

        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" class="form-control" name="location" value="{{ $schema->location }}">
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select class="form-control" name="status">
                <option value="pending" {{ $schema->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approve" {{ $schema->status == 'approve' ? 'selected' : '' }}>Approve</option>
                <option value="refused" {{ $schema->status == 'refused' ? 'selected' : '' }}>Refused</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
