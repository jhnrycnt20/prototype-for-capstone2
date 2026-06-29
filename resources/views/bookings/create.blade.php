@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0">Create Booking</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('bookings.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Guest</label><select name="guest_id" class="form-select">@foreach($guests as $guest)<option value="{{ $guest->id }}">{{ $guest->first_name }} {{ $guest->last_name }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label">Room</label><select name="room_id" class="form-select">@foreach($rooms as $room)<option value="{{ $room->id }}">{{ $room->room_number }} - {{ $room->room_type }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label">Check-in Date</label><input type="date" name="check_in_date" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Check-out Date</label><input type="date" name="check_out_date" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Adults</label><input type="number" name="adults" class="form-control" value="2" required></div>
                <div class="col-md-6"><label class="form-label">Children</label><input type="number" name="children" class="form-control" value="0"></div>
                <div class="col-md-6"><label class="form-label">Total Amount</label><input type="number" step="0.01" name="total_amount" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Booking Status</label><select name="booking_status" class="form-select"><option>Pending</option><option>Confirmed</option><option>Checked In</option><option>Checked Out</option><option>Cancelled</option></select></div>
                <div class="col-12"><label class="form-label">Payment Status</label><select name="payment_status" class="form-select"><option>Pending</option><option>Partial</option><option>Paid</option><option>Cancelled</option></select></div>
                <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control"></textarea></div>
            </div>
            <button class="btn btn-primary mt-3">Save Booking</button>
        </form>
    </div>
</div>
@endsection
