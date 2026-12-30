<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingApiTest extends TestCase
{
    use RefreshDatabase;

    private function createBooking(string $status = 'pending'): Booking
    {
        $user = User::factory()->create();
        $room = Room::create([
            'name' => 'Studio A - Reguler',
            'hourly_rate' => 75000,
            'capacity' => 5,
            'facilities' => 'AC, Drum Pearl, 2 Guitar Amp',
            'status' => 'available',
        ]);

        return Booking::create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'booking_date' => '2027-01-05',
            'start_time' => '14:00:00',
            'end_time' => '16:00:00',
            'duration_hours' => 2,
            'total_price' => 150000,
            'status' => $status,
            'notes' => 'Latihan band',
        ]);
    }

    public function test_can_list_bookings(): void
    {
        $this->createBooking();

        $response = $this->getJson('/api/bookings');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'user_id',
                        'room_id',
                        'booking_date',
                        'start_time',
                        'end_time',
                        'duration_hours',
                        'total_price',
                        'status',
                        'notes',
                    ],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_can_show_single_booking(): void
    {
        $booking = $this->createBooking();

        $response = $this->getJson("/api/bookings/{$booking->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $booking->id)
            ->assertJsonPath('data.total_price', 150000)
            ->assertJsonPath('data.status', 'pending');
    }

    public function test_show_booking_returns_404_when_not_found(): void
    {
        $response = $this->getJson('/api/bookings/999999');

        $response->assertStatus(404);
    }

    public function test_can_create_booking(): void
    {
        $user = User::factory()->create();
        $room = Room::create([
            'name' => 'Studio B - Deluxe',
            'hourly_rate' => 120000,
            'capacity' => 8,
            'facilities' => 'AC, Drum Tama, Keyboard Roland',
            'status' => 'available',
        ]);

        $payload = [
            'user_id' => $user->id,
            'room_id' => $room->id,
            'booking_date' => '2027-01-10',
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'duration_hours' => 2,
            'total_price' => 240000,
            'status' => 'confirmed',
            'notes' => 'Recording demo',
        ];

        $response = $this->postJson('/api/bookings', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.total_price', 240000)
            ->assertJsonPath('data.status', 'confirmed');

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'room_id' => $room->id,
            'booking_date' => '2027-01-10',
        ]);
    }

    public function test_create_booking_fails_validation_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/bookings', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'user_id',
                'room_id',
                'booking_date',
                'start_time',
                'end_time',
                'duration_hours',
                'total_price',
            ]);
    }

    public function test_can_update_booking_with_patch(): void
    {
        $booking = $this->createBooking();

        $response = $this->patchJson("/api/bookings/{$booking->id}", [
            'status' => 'confirmed',
            'notes' => 'Sudah DP',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'confirmed')
            ->assertJsonPath('data.notes', 'Sudah DP');
    }

    public function test_can_update_booking_with_put(): void
    {
        $booking = $this->createBooking();

        $response = $this->putJson("/api/bookings/{$booking->id}", [
            'user_id' => $booking->user_id,
            'room_id' => $booking->room_id,
            'booking_date' => '2027-01-12',
            'start_time' => '15:00:00',
            'end_time' => '18:00:00',
            'duration_hours' => 3,
            'total_price' => 225000,
            'status' => 'completed',
            'notes' => 'Selesai latihan',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.duration_hours', 3)
            ->assertJsonPath('data.total_price', 225000)
            ->assertJsonPath('data.status', 'completed');
    }

    public function test_can_cancel_booking(): void
    {
        $booking = $this->createBooking('pending');

        $response = $this->postJson("/api/bookings/{$booking->id}/cancel");

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'cancelled');
    }

    public function test_can_complete_booking(): void
    {
        $booking = $this->createBooking('confirmed');

        $response = $this->patchJson("/api/bookings/{$booking->id}/complete");

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'completed');
    }

    public function test_can_delete_booking(): void
    {
        $booking = $this->createBooking();

        $response = $this->deleteJson("/api/bookings/{$booking->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
    }
}