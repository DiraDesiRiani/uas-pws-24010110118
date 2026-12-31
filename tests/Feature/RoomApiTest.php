<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomApiTest extends TestCase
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

    protected function createRoom(array $overrides = []): Room
    {
        return Room::create(array_merge([
            'name' => 'Studio A',
            'hourly_rate' => 75000,
            'capacity' => 5,
            'facilities' => 'AC, Drum, Guitar Amp',
            'status' => 'available',
        ], $overrides));
    }

    public function test_can_list_rooms(): void
    {
        $this->createRoom(['name' => 'Studio A']);
        $this->createRoom(['name' => 'Studio B']);

        $response = $this->getJson('/api/rooms');

        $response->assertStatus(200);
    }

    public function test_can_show_single_room(): void
    {
        $room = $this->createRoom();

        $response = $this->getJson("/api/rooms/{$room->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $room->id);
    }

    public function test_create_room_requires_token_and_returns_401(): void
    {
        $response = $this->postJson('/api/rooms', [
            'name' => 'Studio C - Akustik',
            'hourly_rate' => 100000,
            'capacity' => 6,
            'facilities' => 'Drum, Keyboard',
        ]);

        $response->assertStatus(401);
    }

    public function test_create_room_forbidden_for_non_admin_and_returns_403(): void
    {
        $customer = $this->makeCustomer();

        $response = $this->withHeaders($this->authHeadersFor($customer))
            ->postJson('/api/rooms', [
                'name' => 'Studio C - Akustik',
                'hourly_rate' => 100000,
                'capacity' => 6,
                'facilities' => 'Drum, Keyboard',
            ]);

        $response->assertStatus(403);
    }

    public function test_can_create_room(): void
    {
        $admin = $this->makeAdmin();

        $payload = [
            'name' => 'Studio C - Akustik',
            'hourly_rate' => 100000,
            'capacity' => 6,
            'facilities' => 'Drum, Keyboard',
        ];

        $response = $this->withHeaders($this->authHeadersFor($admin))
            ->postJson('/api/rooms', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Studio C - Akustik');

        $this->assertDatabaseHas('rooms', [
            'name' => 'Studio C - Akustik',
        ]);
    }

    public function test_create_room_fails_validation_when_required_fields_missing(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->withHeaders($this->authHeadersFor($admin))
            ->postJson('/api/rooms', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'hourly_rate', 'capacity', 'facilities']);
    }

    public function test_can_update_room_with_patch(): void
    {
        $admin = $this->makeAdmin();
        $room = $this->createRoom();

        $response = $this->withHeaders($this->authHeadersFor($admin))
            ->patchJson("/api/rooms/{$room->id}", [
                'hourly_rate' => 85000,
                'status' => 'maintenance',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.hourly_rate', 85000)
            ->assertJsonPath('data.status', 'maintenance');
    }

    public function test_can_update_room_with_put(): void
    {
        $admin = $this->makeAdmin();
        $room = $this->createRoom();

        $response = $this->withHeaders($this->authHeadersFor($admin))
            ->putJson("/api/rooms/{$room->id}", [
                'name' => 'Studio A - Upgraded',
                'hourly_rate' => 120000,
                'capacity' => 6,
                'facilities' => 'AC, Drum Tama, 2 Guitar Amp',
                'status' => 'available',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Studio A - Upgraded')
            ->assertJsonPath('data.capacity', 6);
    }

    public function test_can_delete_room(): void
    {
        $admin = $this->makeAdmin();
        $room = $this->createRoom();

        $response = $this->withHeaders($this->authHeadersFor($admin))
            ->deleteJson("/api/rooms/{$room->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }
}