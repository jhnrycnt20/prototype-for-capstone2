@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Bookings</h4>
    <a href="{{ route('bookings.create') }}" class="btn btn-primary">New Booking</a>
</div>
<form method="GET" class="mb-3">
    <input type="text" name="search" class="form-control" placeholder="Search bookings" value="{{ request('search') }}">
</form>
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead><tr><th>Reference</th><th>Guest</th><th>Room</th><th>Dates</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->booking_reference }}</td>
                    <td>{{ $booking->guest->first_name }} {{ $booking->guest->last_name }}</td>
                    <td>{{ $booking->room->room_number }}</td>
                    <td>{{ $booking->check_in_date }} -> {{ $booking->check_out_date }}</td>
                    <td><span class="badge bg-success">{{ $booking->booking_status }}</span></td>
                    <td>
                        <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-outline-info">View</a>
                        <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('bookings.destroy', $booking) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Cancel</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $bookings->links() }}
    </div>
</div>
@endsection
