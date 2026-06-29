@extends('layouts.app')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Bookings</h6>
                        <h3>{{ $totalBookings }}</h3>
                    </div>
                    <div class="card-icon text-primary">📅</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Available Rooms</h6>
                        <h3>{{ $availableRooms }}</h3>
                    </div>
                    <div class="card-icon text-success">🏨</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Occupied Rooms</h6>
                        <h3>{{ $occupiedRooms }}</h3>
                    </div>
                    <div class="card-icon text-warning">🛏️</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Guests</h6>
                        <h3>{{ $totalGuests }}</h3>
                    </div>
                    <div class="card-icon text-info">👥</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Revenue</h6>
                        <h3>${{ number_format($revenue, 2) }}</h3>
                    </div>
                    <div class="card-icon text-danger">💵</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Recent Reservations</h5>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Status</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentBookings as $booking)
                <tr>
                    <td>{{ $booking->booking_reference }}</td>
                    <td>{{ $booking->guest->first_name }} {{ $booking->guest->last_name }}</td>
                    <td>{{ $booking->room->room_number }}</td>
                    <td><span class="badge bg-primary">{{ $booking->booking_status }}</span></td>
                    <td>${{ number_format($booking->total_amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
