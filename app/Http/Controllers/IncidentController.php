<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Incident;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $query = Incident::with('booking')->latest();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%");
        }

        $incidents = $query->paginate(10)->withQueryString();

        return view('incidents.index', compact('incidents'));
    }

    public function create()
    {
        $bookings = Booking::all();

        return view('incidents.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'booking_id' => 'nullable|exists:bookings,id',
            'title' => 'required',
            'description' => 'required',
            'reported_by' => 'required',
            'status' => 'required',
            'date_reported' => 'required|date',
        ]);

        Incident::create($data);

        return redirect()->route('incidents.index')->with('success', 'Incident report saved successfully.');
    }

    public function edit(Incident $incident)
    {
        $bookings = Booking::all();

        return view('incidents.edit', compact('incident', 'bookings'));
    }

    public function update(Request $request, Incident $incident)
    {
        $data = $request->validate([
            'booking_id' => 'nullable|exists:bookings,id',
            'title' => 'required',
            'description' => 'required',
            'reported_by' => 'required',
            'status' => 'required',
            'date_reported' => 'required|date',
        ]);

        $incident->update($data);

        return redirect()->route('incidents.index')->with('success', 'Incident report updated successfully.');
    }

    public function destroy(Incident $incident)
    {
        $incident->delete();

        return redirect()->route('incidents.index')->with('success', 'Incident report deleted successfully.');
    }
}
