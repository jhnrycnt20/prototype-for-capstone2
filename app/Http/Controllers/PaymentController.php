<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking.guest')->latest()->paginate(10);

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $bookings = Booking::with('guest')->get();

        return view('payments.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'room_charges' => 'required|numeric',
            'additional_charges' => 'nullable|numeric',
            'total_amount' => 'required|numeric',
            'payment_method' => 'required',
            'payment_status' => 'required',
        ]);

        $data['receipt_number'] = 'RC-' . strtoupper(Str::random(6));
        $payment = Payment::create($data);

        $payment->booking->update(['payment_status' => $data['payment_status']]);

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        return view('payments.show', compact('payment'));
    }

    public function receipt(Payment $payment)
    {
        return view('payments.receipt', compact('payment'));
    }
}
