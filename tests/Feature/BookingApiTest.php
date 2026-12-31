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

    protected function authHeadersFor(User $user): array
    {
        $token = auth('api')->login($user);

        return [
            'Authorization' => "Bearer {$token}",
            'Accept' => 'application/json',
        ];
    }

    protected function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    protected function makeCustomer(): User
    {
        return User::factory()->create(['role' => 'customer']);
    }

    protected function createRoom(int $hourlyRate = 75000): Room
    {
        return Room::create([
            'name' => 'Studio A',
            'hourly_rate' => $hourlyRate,
            'capacity' => 5,
            'facilities' => 'AC, Drum, Guitar Amp',
            'status' => 'available',
        ]);
    }

    protected function createBooking(string $status = 'pending', ?User $owner = null, ?Room $room = null): Booking
    {
        $user = $owner ?? $this->makeCustomer();
        $studio = $room ?? $this->createRoom(75000);

        return Booking::create([
            'user_id' => $user->id,
            'room_id' => $studio->id,
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'duration_hours' => 2,
            'total_price' => $studio->hourly_rate * 2,
            'status' => $status,
        ]);
    }

    public function test_bookings_endpoints_require_token_and_return_401(): void
    {
        $this->getJson('/api/bookings')->assertStatus(401);
        $this->postJson('/api/bookings', [])->assertStatus(401);
    }

    public function test_can_list_bookings(): void
    {
        $admin = $this->makeAdmin();
        $this->createBooking();

        $response = $this->withHeaders($this->authHeadersFor($admin))
            ->getJson('/api/bookings');

        $response->assertStatus(200);
    }

    public function test_can_show_single_booking(): void
    {
        $customer = $this->makeCustomer();
        $booking = $this->createBooking('pending', $customer);

        $response = $this->withHeaders($this->authHeadersFor($customer))
            ->getJson("/api/bookings/{$booking->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $booking->id);
    }

    public function test_show_booking_forbidden_for_other_user_and_returns_403(): void
    {
        $owner = $this->makeCustomer();
        $otherUser = $this->makeCustomer();
        $booking = $this->createBooking('pending', $owner);

        $response = $this->withHeaders($this->authHeadersFor($otherUser))
            ->getJson("/api/bookings/{$booking->id}");

        $response->assertStatus(403);
    }

    public function test_show_booking_returns_404_when_not_found(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->withHeaders($this->authHeadersFor($admin))
            ->getJson('/api/bookings/999999');

        $response->assertStatus(404);
    }

    public function test_can_create_booking(): void
    {
        $customer = $this->makeCustomer();
        $room = $this->createRoom(120000);

        $payload = [
            'user_id' => $customer->id,
            'room_id' => $room->id,
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '14:00:00',
            'end_time' => '16:00:00',
            'duration_hours' => 2,
            'total_price' => 240000,
            'status' => 'confirmed',
        ];

        $response = $this->withHeaders($this->authHeadersFor($customer))
            ->postJson('/api/bookings', $payload);

        $response->assertStatus(201);
    }

    public function test_create_booking_fails_validation_when_required_fields_missing(): void
    {
        $customer = $this->makeCustomer();

        $response = $this->withHeaders($this->authHeadersFor($customer))
            ->postJson('/api/bookings', []);

        $response->assertStatus(422);
    }

    public function test_can_update_booking_with_patch(): void
    {
        $customer = $this->makeCustomer();
        $booking = $this->createBooking('pending', $customer);

        $response = $this->withHeaders($this->authHeadersFor($customer))
            ->patchJson("/api/bookings/{$booking->id}", [
                'status' => 'confirmed',
                'notes' => 'Sudah DP',
            ]);

        $response->assertStatus(200);
    }

    public function test_can_update_booking_with_put(): void
    {
        $customer = $this->makeCustomer();
        $booking = $this->createBooking('pending', $customer);

        $response = $this->withHeaders($this->authHeadersFor($customer))
            ->putJson("/api/bookings/{$booking->id}", [
                'user_id' => $customer->id,
                'room_id' => $booking->room_id,
                'booking_date' => $booking->booking_date,
                'start_time' => '10:00:00',
                'end_time' => '13:00:00',
                'duration_hours' => 3,
                'total_price' => 225000,
                'status' => 'completed',
                'notes' => 'Selesai latihan',
            ]);

        $response->assertStatus(200);
    }

    public function test_can_cancel_booking(): void
    {
        $customer = $this->makeCustomer();
        $booking = $this->createBooking('pending', $customer);

        $response = $this->withHeaders($this->authHeadersFor($customer))
            ->postJson("/api/bookings/{$booking->id}/cancel");

        $response->assertStatus(200);
    }

    public function test_complete_booking_forbidden_for_non_admin_and_returns_403(): void
    {
        $customer = $this->makeCustomer();
        $booking = $this->createBooking('confirmed', $customer);

        $response = $this->withHeaders($this->authHeadersFor($customer))
            ->patchJson("/api/bookings/{$booking->id}/complete");

        $response->assertStatus(403);
    }

    public function test_can_complete_booking(): void
    {
        $admin = $this->makeAdmin();
        $booking = $this->createBooking('confirmed');

        $response = $this->withHeaders($this->authHeadersFor($admin))
            ->patchJson("/api/bookings/{$booking->id}/complete");

        $response->assertStatus(200);
    }

    public function test_can_delete_booking(): void
    {
        $admin = $this->makeAdmin();
        $booking = $this->createBooking();

        $response = $this->withHeaders($this->authHeadersFor($admin))
            ->deleteJson("/api/bookings/{$booking->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
    }
}