@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Raw Land</h2>
    <form action="{{ route('rawland.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="identity">Identity File</label>
            <input type="file" name="identity" class="form-control">
        </div>
        <div class="form-group">
            <label for="electronic_instrument">Electronic Instrument File</label>
            <input type="file" name="electronic_instrument" class="form-control">
        </div>
        <div class="form-group">
            <label for="city_name">City Name</label>
            <input type="text" name="city_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="district_name">District Name</label>
            <input type="text" name="district_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="price">Price</label>
            <input type="number" name="price" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" name="location" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" class="form-control">
                <option value="pending">Pending</option>
                <option value="approve">Approve</option>
                <option value="refused">Refused</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection
