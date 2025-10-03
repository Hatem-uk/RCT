@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Raw Land</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('rawland.update', $rawLand->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Identity File -->
        <div class="form-group">
            <label for="identity">Identity File</label>
            <input type="file" name="identity" id="identity" class="form-control">
            @if($rawLand->identity)
                <small>Current File: <a href="{{ asset($rawLand->identity) }}" target="_blank">{{ basename($rawLand->identity) }}</a></small>
            @endif
            @error('identity')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Electronic Instrument -->
        <div class="form-group">
            <label for="electronic_instrument">Electronic Instrument</label>
            <input type="file" name="electronic_instrument" id="electronic_instrument" class="form-control">
            @if($rawLand->electronic_instrument)
                <small>Current File: <a href="{{ asset($rawLand->electronic_instrument) }}" target="_blank">{{ basename($rawLand->electronic_instrument) }}</a></small>
            @endif
            @error('electronic_instrument')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- City Name -->
        <div class="form-group">
            <label for="city_name">City Name</label>
            <input type="text" name="city_name" id="city_name" class="form-control" value="{{ old('city_name', $rawLand->city_name) }}" required>
            @error('city_name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- District Name -->
        <div class="form-group">
            <label for="district_name">District Name</label>
            <input type="text" name="district_name" id="district_name" class="form-control" value="{{ old('district_name', $rawLand->district_name) }}" required>
            @error('district_name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Price -->
        <div class="form-group">
            <label for="price">Price</label>
            <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $rawLand->price) }}" required>
            @error('price')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Location -->
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $rawLand->location) }}" required>
            @error('location')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Status -->
        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="pending" {{ $rawLand->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approve" {{ $rawLand->status == 'approve' ? 'selected' : '' }}>Approve</option>
                <option value="refused" {{ $rawLand->status == 'refused' ? 'selected' : '' }}>Refused</option>
            </select>
            @error('status')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">Update Raw Land</button>
        <a href="{{ route('rawland.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
