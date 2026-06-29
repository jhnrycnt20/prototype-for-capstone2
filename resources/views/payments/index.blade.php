@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Payments</h4>
    <a href="{{ route('payments.create') }}" class="btn btn-primary">Record Payment</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead><tr><th>Receipt</th><th>Booking</th><th>Guest</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($payments as $payment)
                <tr>
                    <td>{{ $payment->receipt_number }}</td>
                    <td>{{ $payment->booking->booking_reference }}</td>
                    <td>{{ $payment->booking->guest->first_name }} {{ $payment->booking->guest->last_name }}</td>
                    <td>${{ number_format($payment->total_amount, 2) }}</td>
                    <td><span class="badge bg-success">{{ $payment->payment_status }}</span></td>
                    <td><a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-info">View</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $payments->links() }}
    </div>
</div>
@endsection
