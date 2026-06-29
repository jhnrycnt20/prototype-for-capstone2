<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guanzon Resort Booking and Facility Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; }
        .hero { background: linear-gradient(135deg, #2563eb, #38bdf8); color: white; }
        .room-card { border: 0; border-radius: 1rem; overflow: hidden; }
        .room-image { height: 170px; object-fit: cover; }
    </style>
</head>
<body>
<div class="hero py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-5 fw-bold">Welcome to Guanzon Resort Booking and Facility Management System</h1>
                <p class="lead">Browse our premium rooms and make your reservation in just a few steps.</p>
            </div>
            <div class="col-lg-5">
                <div class="card text-dark shadow">
                    <div class="card-body">
                        <h5 class="card-title">Reserve Your Stay</h5>
                        <p class="text-muted">Your personal details are collected only when you submit a booking request.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container py-5">
    <h3 class="mb-4">Featured Rooms</h3>
    <div class="row g-4">
        @foreach($rooms as $room)
        @php
            $images = [
                'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=80',
            ];
            $image = $images[$loop->index % count($images)];
            $displayPrice = rand(2000, 2500);
            $priceLabel = '₱' . number_format($displayPrice, 0) . '/night';
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card room-card shadow-sm h-100">
                <img src="{{ $image }}" class="room-image" alt="Room preview">
                <div class="card-body">
                    <h5 class="card-title">{{ $room->room_number }} - {{ $room->room_type }}</h5>
                    <p class="text-muted mb-2">{{ $room->description }}</p>
                    <p class="mb-1"><strong>Capacity:</strong> {{ $room->capacity }} guests</p>
                    <p class="mb-1"><strong>Status:</strong> <span class="badge bg-success">{{ $room->status }}</span></p>
                    <p class="fw-bold text-primary">From {{ $priceLabel }}</p>
                    <a href="#booking-form" class="btn btn-outline-primary btn-sm">Book Now</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card shadow mt-5" id="booking-form">
        <div class="card-body p-4">
            <h4 class="mb-3">Book a Room</h4>
            <p class="text-muted">Please fill in your personal information before submitting your booking request.</p>
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <form method="POST" action="{{ route('guest.booking') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">First Name</label><input type="text" name="first_name" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Last Name</label><input type="text" name="last_name" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Contact Number</label><input type="text" name="contact_number" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Room</label><select name="room_id" class="form-select">@foreach($rooms as $room)@php $displayPrice = rand(2000, 2500); $priceLabel = '₱' . number_format($displayPrice, 0); @endphp<option value="{{ $room->id }}">{{ $room->room_number }} - {{ $room->room_type }} ({{ $priceLabel }})</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label">Total Amount</label><input type="number" step="0.01" name="total_amount" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Check-in Date</label><input type="date" name="check_in_date" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Check-out Date</label><input type="date" name="check_out_date" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Adults</label><input type="number" name="adults" class="form-control" value="2" required></div>
                    <div class="col-md-6"><label class="form-label">Children</label><input type="number" name="children" class="form-control" value="0"></div>
                    <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control"></textarea></div>
                </div>
                <button class="btn btn-primary mt-4">Submit Booking</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
