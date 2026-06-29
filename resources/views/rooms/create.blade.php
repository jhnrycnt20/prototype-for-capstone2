@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0">Create Room</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('rooms.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Room Number</label><input type="text" name="room_number" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Room Type</label><input type="text" name="room_type" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Capacity</label><input type="number" name="capacity" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Price</label><input type="number" step="0.01" name="price" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option>Available</option><option>Reserved</option><option>Occupied</option><option>Maintenance</option></select></div>
                <div class="col-md-6"><label class="form-label">Room Image</label><input type="file" name="image" class="form-control"></div>
                <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control"></textarea></div>
            </div>
            <button class="btn btn-primary mt-3">Save Room</button>
        </form>
    </div>
</div>
@endsection
