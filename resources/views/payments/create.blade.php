@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0">Record Payment</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('payments.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Booking</label><select name="booking_id" class="form-select">@foreach($bookings as $booking)<option value="{{ $booking->id }}">{{ $booking->booking_reference }} - {{ $booking->guest->first_name }} {{ $booking->guest->last_name }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label">Room Charges</label><input type="number" step="0.01" name="room_charges" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Additional Charges</label><input type="number" step="0.01" name="additional_charges" class="form-control" value="0"></div>
                <div class="col-md-6"><label class="form-label">Total Amount</label><input type="number" step="0.01" name="total_amount" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Payment Method</label><select name="payment_method" class="form-select"><option>Cash</option><option>Card</option><option>Bank Transfer</option></select></div>
                <div class="col-md-6"><label class="form-label">Payment Status</label><select name="payment_status" class="form-select"><option>Pending</option><option>Partial</option><option>Paid</option></select></div>
            </div>
            <button class="btn btn-primary mt-3">Save Payment</button>
        </form>
    </div>
</div>
@endsection
