<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Payment;
use App\Models\Room;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();
        $availableRooms = Room::where('status', 'Available')->count();
        $occupiedRooms = Room::where('status', 'Occupied')->count();
        $totalGuests = Guest::count();
        $revenue = Payment::sum('total_amount');
        $recentBookings = Booking::with(['guest', 'room'])->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalBookings',
            'availableRooms',
            'occupiedRooms',
            'totalGuests',
            'revenue',
            'recentBookings'
        ));
    }

    public function reports()
    {
        $bookings = Booking::with(['guest', 'room'])->latest()->get();
        $revenue = Payment::sum('total_amount');
        $occupancyRate = Room::count() > 0 ? round(($occupiedRooms = Room::where('status', 'Occupied')->count()) / Room::count() * 100, 1) : 0;

        return view('dashboard.reports', compact('bookings', 'revenue', 'occupancyRate'));
    }
}
