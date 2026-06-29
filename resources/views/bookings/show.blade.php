@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Booking Details</h5>
        <div>
            <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-outline-primary btn-sm">Edit</a>
            <form method="POST" action="{{ route('bookings.destroy', $booking) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Cancel</button></form>
        </div>
    </div>
    <div class="card-body">
        <p><strong>Reference:</strong> {{ $booking->booking_reference }}</p>
        <p><strong>Guest:</strong> {{ $booking->guest->first_name }} {{ $booking->guest->last_name }}</p>
        <p><strong>Room:</strong> {{ $booking->room->room_number }}</p>
        <p><strong>Dates:</strong> {{ $booking->check_in_date }} to {{ $booking->check_out_date }}</p>
        <p><strong>Amount:</strong> ${{ number_format($booking->total_amount, 2) }}</p>
        <p><strong>Status:</strong> {{ $booking->booking_status }}</p>
        <p><strong>Payment:</strong> {{ $booking->payment_status }}</p>
        <p><strong>Notes:</strong> {{ $booking->notes }}</p>
    </div>
</div>
@endsection
