<?php

namespace Tests\Feature;

use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_rooms(): void
    {
        Room::create([
            'name' => 'Studio A - Reguler',
            'hourly_rate' => 75000,
            'capacity' => 5,
            'facilities' => 'AC, Drum Pearl, 2 Guitar Amp',
            'status' => 'available',
        ]);

        $response = $this->getJson('/api/rooms');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'hourly_rate', 'capacity', 'facilities', 'status'],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_can_show_single_room(): void
    {
        $room = Room::create([
            'name' => 'Studio B - Deluxe',
            'hourly_rate' => 120000,
            'capacity' => 8,
            'facilities' => 'AC, Drum Tama, Keyboard Roland',
            'status' => 'available',
        ]);

        $response = $this->getJson("/api/rooms/{$room->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Studio B - Deluxe')
            ->assertJsonPath('data.hourly_rate', 120000);
    }

    public function test_can_create_room(): void
    {
        $payload = [
            'name' => 'Studio C - Akustik',
            'hourly_rate' => 55000,
            'capacity' => 4,
            'facilities' => 'AC, Cajon, 2 Mic Condenser',
            'status' => 'available',
        ];

        $response = $this->postJson('/api/rooms', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Studio C - Akustik');

        $this->assertDatabaseHas('rooms', [
            'name' => 'Studio C - Akustik',
        ]);
    }

    public function test_create_room_fails_validation_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/rooms', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'hourly_rate', 'capacity', 'facilities']);
    }

    public function test_can_update_room_with_patch(): void
    {
        $room = Room::create([
            'name' => 'Studio A - Reguler',
            'hourly_rate' => 75000,
            'capacity' => 5,
            'facilities' => 'AC, Drum Pearl',
            'status' => 'available',
        ]);

        $response = $this->patchJson("/api/rooms/{$room->id}", [
            'hourly_rate' => 85000,
            'status' => 'maintenance',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.hourly_rate', 85000)
            ->assertJsonPath('data.status', 'maintenance');
    }

    public function test_can_update_room_with_put(): void
    {
        $room = Room::create([
            'name' => 'Studio A - Reguler',
            'hourly_rate' => 75000,
            'capacity' => 5,
            'facilities' => 'AC, Drum Pearl',
            'status' => 'available',
        ]);

        $response = $this->putJson("/api/rooms/{$room->id}", [
            'name' => 'Studio A - Upgraded',
            'hourly_rate' => 95000,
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
        $room = Room::create([
            'name' => 'Studio Lama',
            'hourly_rate' => 50000,
            'capacity' => 4,
            'facilities' => 'AC, Drum',
            'status' => 'available',
        ]);

        $response = $this->deleteJson("/api/rooms/{$room->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }
}