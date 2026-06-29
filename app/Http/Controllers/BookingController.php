<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['guest', 'room'])->latest();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('guest', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            })->orWhere('booking_reference', 'like', "%{$search}%");
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $guests = Guest::all();
        $rooms = Room::all();

        return view('bookings.create', compact('guests', 'rooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after_or_equal:check_in_date',
            'adults' => 'required|integer|min:1',
            'children' => 'nullable|integer|min:0',
            'total_amount' => 'required|numeric',
            'booking_status' => 'required',
            'payment_status' => 'required',
            'notes' => 'nullable',
        ]);

        $data['booking_reference'] = $data['booking_reference'] ?? 'RP' . strtoupper(Str::random(6));

        if ($this->hasConflict($data['room_id'], $data['check_in_date'], $data['check_out_date'])) {
            return back()->withErrors(['room_id' => 'The selected room is already booked for the requested dates.'])->withInput();
        }

        $booking = Booking::create($data);
        $this->syncRoomStatus($booking);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    }

    public function show(Booking $booking)
    {
        $booking->load(['guest', 'room', 'payments', 'incidents']);

        return view('bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $guests = Guest::all();
        $rooms = Room::all();

        return view('bookings.edit', compact('booking', 'guests', 'rooms'));
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after_or_equal:check_in_date',
            'adults' => 'required|integer|min:1',
            'children' => 'nullable|integer|min:0',
            'total_amount' => 'required|numeric',
            'booking_status' => 'required',
            'payment_status' => 'required',
            'notes' => 'nullable',
        ]);

        if ($this->hasConflict($data['room_id'], $data['check_in_date'], $data['check_out_date'], $booking->id)) {
            return back()->withErrors(['room_id' => 'The selected room is already booked for the requested dates.'])->withInput();
        }

        $booking->update($data);
        $this->syncRoomStatus($booking);

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        $booking->update(['booking_status' => 'Cancelled', 'payment_status' => 'Cancelled']);
        $this->syncRoomStatus($booking);

        return redirect()->route('bookings.index')->with('success', 'Booking cancelled successfully.');
    }

    public function checkin(Booking $booking)
    {
        $booking->update(['booking_status' => 'Checked In']);
        $this->syncRoomStatus($booking);

        return back()->with('success', 'Guest checked in successfully.');
    }

    public function checkout(Booking $booking)
    {
        $booking->update(['booking_status' => 'Checked Out']);
        $this->syncRoomStatus($booking);

        return back()->with('success', 'Guest checked out successfully.');
    }

    private function hasConflict(int $roomId, string $checkIn, string $checkOut, ?int $ignoreId = null): bool
    {
        return Booking::where('room_id', $roomId)
            ->where('id', '!=', $ignoreId ?? 0)
            ->where('booking_status', '!=', 'Cancelled')
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->whereBetween('check_in_date', [$checkIn, $checkOut])
                    ->orWhereBetween('check_out_date', [$checkIn, $checkOut])
                    ->orWhere(function ($sub) use ($checkIn, $checkOut) {
                        $sub->where('check_in_date', '<=', $checkIn)
                            ->where('check_out_date', '>=', $checkOut);
                    });
            })->exists();
    }

    private function syncRoomStatus(Booking $booking): void
    {
        $room = $booking->room;
        if (!$room) {
            return;
        }

        $status = match ($booking->booking_status) {
            'Checked In' => 'Occupied',
            'Confirmed', 'Pending' => 'Reserved',
            'Checked Out', 'Cancelled' => 'Available',
            default => $room->status,
        };

        $room->update(['status' => $status]);
    }
}
