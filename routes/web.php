<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::get('/guest-booking', function () {
        $rooms = \App\Models\Room::where('status', '!=', 'Maintenance')->get();
        return view('guest.booking', compact('rooms'));
    })->name('guest.booking');

    Route::post('/guest-booking', function (\Illuminate\Http\Request $request) {
        $data = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'contact_number' => 'required',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after_or_equal:check_in_date',
            'adults' => 'required|integer|min:1',
            'children' => 'nullable|integer|min:0',
            'total_amount' => 'required|numeric',
            'notes' => 'nullable',
        ]);

        $guest = \App\Models\Guest::firstOrCreate(
            ['email' => $data['email']],
            [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'contact_number' => $data['contact_number'],
                'address' => 'Guest portal booking',
            ]
        );

        $room = \App\Models\Room::findOrFail($data['room_id']);
        $booking = \App\Models\Booking::create([
            'booking_reference' => 'GP' . strtoupper(\Illuminate\Support\Str::random(6)),
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'check_in_date' => $data['check_in_date'],
            'check_out_date' => $data['check_out_date'],
            'adults' => $data['adults'],
            'children' => $data['children'] ?? 0,
            'total_amount' => $data['total_amount'],
            'booking_status' => 'Pending',
            'payment_status' => 'Pending',
            'notes' => $data['notes'] ?? null,
        ]);

        $room->update(['status' => 'Reserved']);

        return redirect()->route('guest.booking')->with('success', 'Your room request has been received.');
    });

    Route::post('/login', function (\Illuminate\Http\Request $request) {
        $credentials = $request->only('email', 'password');

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    });
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    })->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');

    Route::middleware('role:Owner,Resort Manager')->group(function () {
        Route::resource('rooms', RoomController::class);
        Route::resource('guests', GuestController::class);
        Route::resource('incidents', IncidentController::class);
    });

    Route::middleware('role:Owner,Resort Manager,Front Desk Staff')->group(function () {
        Route::resource('bookings', BookingController::class);
        Route::post('/bookings/{booking}/checkin', [BookingController::class, 'checkin'])->name('bookings.checkin');
        Route::post('/bookings/{booking}/checkout', [BookingController::class, 'checkout'])->name('bookings.checkout');
    });

    Route::middleware('role:Owner,Cashier')->group(function () {
        Route::resource('payments', PaymentController::class);
        Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
    });
});
