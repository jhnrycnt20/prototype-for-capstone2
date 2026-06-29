<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Incident;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['Owner', 'Resort Manager', 'Front Desk Staff', 'Cashier', 'Security Personnel'];
        foreach ($roles as $role) {
            User::firstOrCreate(
                ['email' => strtolower(str_replace(' ', '.', $role)) . '@reservepro.com'],
                [
                    'name' => $role,
                    'password' => bcrypt('password'),
                    'role' => $role,
                ]
            );
        }

        $rooms = [];
        for ($i = 1; $i <= 20; $i++) {
            $room = Room::firstOrCreate(
                ['room_number' => 'R' . str_pad($i, 3, '0', STR_PAD_LEFT)],
                [
                    'room_type' => $i % 3 === 0 ? 'Deluxe' : ($i % 2 === 0 ? 'Suite' : 'Standard'),
                    'capacity' => $i % 3 === 0 ? 4 : 2,
                    'price' => 120 + ($i % 5 * 20),
                    'status' => ['Available', 'Reserved', 'Occupied', 'Maintenance'][$i % 4],
                    'description' => 'Comfortable room with resort amenities.',
                    'image_path' => 'rooms/default.jpg',
                ]
            );
            $rooms[] = $room;
        }

        $guests = [];
        for ($i = 1; $i <= 30; $i++) {
            $guest = Guest::firstOrCreate(
                ['email' => 'guest' . $i . '@example.com'],
                [
                    'first_name' => 'Guest' . $i,
                    'last_name' => 'Sample',
                    'contact_number' => '+63' . rand(900000000, 999999999),
                    'address' => 'Sample Address ' . $i,
                ]
            );
            $guests[] = $guest;
        }

        for ($i = 1; $i <= 50; $i++) {
            $guest = $guests[array_rand($guests)];
            $room = $rooms[array_rand($rooms)];
            $checkIn = now()->subDays(rand(1, 20));
            $checkOut = $checkIn->copy()->addDays(rand(1, 4));
            $booking = Booking::firstOrCreate(
                ['booking_reference' => 'RP' . str_pad($i, 4, '0', STR_PAD_LEFT)],
                [
                    'guest_id' => $guest->id,
                    'room_id' => $room->id,
                    'check_in_date' => $checkIn->toDateString(),
                    'check_out_date' => $checkOut->toDateString(),
                    'adults' => 2,
                    'children' => rand(0, 2),
                    'total_amount' => $room->price * rand(1, 3),
                    'booking_status' => ['Confirmed', 'Checked In', 'Checked Out', 'Cancelled'][rand(0, 3)],
                    'payment_status' => ['Paid', 'Pending', 'Partial'][rand(0, 2)],
                    'notes' => 'Sample booking',
                ]
            );

            Payment::firstOrCreate(
                ['booking_id' => $booking->id],
                [
                    'room_charges' => $booking->total_amount,
                    'additional_charges' => rand(0, 50),
                    'total_amount' => $booking->total_amount + rand(0, 50),
                    'payment_method' => ['Cash', 'Card', 'Bank Transfer'][rand(0, 2)],
                    'payment_status' => 'Paid',
                    'receipt_number' => 'RC-' . Str::random(5),
                ]
            );

            Incident::firstOrCreate(
                ['title' => 'Maintenance Report ' . $i],
                [
                    'booking_id' => $booking->id,
                    'description' => 'Sample incident for prototype testing.',
                    'reported_by' => 'Security Personnel',
                    'status' => ['Open', 'Resolved'][rand(0, 1)],
                    'date_reported' => now()->subDays(rand(1, 10))->toDateString(),
                ]
            );
        }
    }
}
