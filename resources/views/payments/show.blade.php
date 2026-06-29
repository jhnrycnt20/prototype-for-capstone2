@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0">Payment Details</h5></div>
    <div class="card-body">
        <p><strong>Receipt:</strong> {{ $payment->receipt_number }}</p>
        <p><strong>Booking:</strong> {{ $payment->booking->booking_reference }}</p>
        <p><strong>Guest:</strong> {{ $payment->booking->guest->first_name }} {{ $payment->booking->guest->last_name }}</p>
        <p><strong>Room Charges:</strong> ${{ number_format($payment->room_charges, 2) }}</p>
        <p><strong>Additional Charges:</strong> ${{ number_format($payment->additional_charges, 2) }}</p>
        <p><strong>Total Amount:</strong> ${{ number_format($payment->total_amount, 2) }}</p>
        <p><strong>Payment Method:</strong> {{ $payment->payment_method }}</p>
        <p><strong>Status:</strong> {{ $payment->payment_status }}</p>
        <a href="{{ route('payments.receipt', $payment) }}" class="btn btn-outline-success">Printable Receipt</a>
    </div>
</div>
@endsection
