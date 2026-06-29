<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
<div class="container">
    <h3>ReservePro Receipt</h3>
    <p>Receipt Number: {{ $payment->receipt_number }}</p>
    <p>Booking: {{ $payment->booking->booking_reference }}</p>
    <p>Guest: {{ $payment->booking->guest->first_name }} {{ $payment->booking->guest->last_name }}</p>
    <p>Total Amount: ${{ number_format($payment->total_amount, 2) }}</p>
    <p>Payment Status: {{ $payment->payment_status }}</p>
    <button class="btn btn-primary" onclick="window.print()">Print Receipt</button>
</div>
</body>
</html>
