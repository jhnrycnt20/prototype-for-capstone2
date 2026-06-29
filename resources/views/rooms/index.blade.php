@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Rooms</h4>
    <a href="{{ route('rooms.create') }}" class="btn btn-primary">Add Room</a>
</div>
<form method="GET" class="mb-3">
    <input type="text" name="search" class="form-control" placeholder="Search rooms" value="{{ request('search') }}">
</form>
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Room #</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rooms as $room)
                <tr>
                    <td>{{ $room->room_number }}</td>
                    <td>{{ $room->room_type }}</td>
                    <td>{{ $room->capacity }}</td>
                    <td>${{ number_format($room->price, 2) }}</td>
                    <td><span class="badge bg-info text-dark">{{ $room->status }}</span></td>
                    <td>
                        <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('rooms.destroy', $room) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $rooms->links() }}
    </div>
</div>
@endsection
