<?php

namespace Tests\Feature;

use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_book_a_room_without_logging_in(): void
    {
        $room = Room::create([
            'room_number' => 'R001',
            'room_type' => 'Standard',
            'capacity' => 2,
            'price' => 150,
            'status' => 'Available',
            'description' => 'Test room',
        ]);

        $response = $this->post('/guest-booking', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'contact_number' => '+639171234567',
            'room_id' => $room->id,
            'check_in_date' => now()->addDay()->toDateString(),
            'check_out_date' => now()->addDays(3)->toDateString(),
            'adults' => 2,
            'children' => 0,
            'total_amount' => 300,
            'notes' => 'Guest booking test',
        ]);

        $response->assertRedirect('/guest-booking');
        $this->assertDatabaseCount('guests', 1);
        $this->assertDatabaseCount('bookings', 1);
    }
}
