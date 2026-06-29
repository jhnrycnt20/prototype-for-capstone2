@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Reports</h5>
        <button class="btn btn-outline-primary">Export to PDF</button>
    </div>
    <div class="card-body">
        <p><strong>Reservation Report:</strong> {{ $bookings->count() }} bookings recorded.</p>
        <p><strong>Guest Report:</strong> {{ \App\Models\Guest::count() }} guests registered.</p>
        <p><strong>Revenue Report:</strong> ${{ number_format($revenue, 2) }} collected.</p>
        <p><strong>Occupancy Report:</strong> {{ $occupancyRate }}% occupancy rate.</p>
    </div>
</div>
@endsection
