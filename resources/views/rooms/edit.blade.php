@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0">Edit Room</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('rooms.update', $room) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Room Number</label><input type="text" name="room_number" class="form-control" value="{{ $room->room_number }}" required></div>
                <div class="col-md-6"><label class="form-label">Room Type</label><input type="text" name="room_type" class="form-control" value="{{ $room->room_type }}" required></div>
                <div class="col-md-6"><label class="form-label">Capacity</label><input type="number" name="capacity" class="form-control" value="{{ $room->capacity }}" required></div>
                <div class="col-md-6"><label class="form-label">Price</label><input type="number" step="0.01" name="price" class="form-control" value="{{ $room->price }}" required></div>
                <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option {{ $room->status == 'Available' ? 'selected' : '' }}>Available</option><option {{ $room->status == 'Reserved' ? 'selected' : '' }}>Reserved</option><option {{ $room->status == 'Occupied' ? 'selected' : '' }}>Occupied</option><option {{ $room->status == 'Maintenance' ? 'selected' : '' }}>Maintenance</option></select></div>
                <div class="col-md-6"><label class="form-label">Room Image</label><input type="file" name="image" class="form-control"></div>
                <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control">{{ $room->description }}</textarea></div>
            </div>
            <button class="btn btn-primary mt-3">Update Room</button>
        </form>
    </div>
</div>
@endsection
