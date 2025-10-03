@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Old Building</h1>

    <form action="{{ route('oldbuildings.update', $oldBuilding->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="identity">Identity</label>
            <input type="file" class="form-control" name="identity" id="identity">
        </div>

        <div class="form-group">
            <label for="identity_number">Identity Number</label>
            <input type="text" class="form-control" name="identity_number" value="{{ $oldBuilding->identity_number }}">
        </div>

        <div class="form-group">
            <label for="client_birth">Client Birth</label>
            <input type="date" class="form-control" name="client_birth" value="{{ $oldBuilding->client_birth }}">
        </div>

        <div class="form-group">
            <label for="electronic_instrument">Electronic Instrument</label>
            <input type="file" class="form-control" name="electronic_instrument" id="electronic_instrument">
        </div>

        <div class="form-group">
            <label for="city_name">City Name</label>
            <input type="text" class="form-control" name="city_name" value="{{ $oldBuilding->city_name }}">
        </div>

        <div class="form-group">
            <label for="district_name">District Name</label>
            <input type="text" class="form-control" name="district_name" value="{{ $oldBuilding->district_name }}">
        </div>

        <div class="form-group">
            <label for="price">Price</label>
            <input type="text" class="form-control" name="price" value="{{ $oldBuilding->price }}">
        </div>

        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" class="form-control" name="location" value="{{ $oldBuilding->location }}">
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select class="form-control" name="status">
                <option value="pending" {{ $oldBuilding->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approve" {{ $oldBuilding->status == 'approve' ? 'selected' : '' }}>Approve</option>
                <option value="refused" {{ $oldBuilding->status == 'refused' ? 'selected' : '' }}>Refused</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
