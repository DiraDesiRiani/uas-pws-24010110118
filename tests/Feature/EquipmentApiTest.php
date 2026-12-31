<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class EquipmentApiTest extends TestCase
{
    use RefreshDatabase;

    private function token(string $role): string
    {
        return JWTAuth::fromUser(User::factory()->create(['role' => $role]));
    }

    private function data(): array
    {
        return ['name' => 'Bass', 'category' => 'gitar', 'stock' => 2, 'rental_price' => 20000];
    }

    public function test_melihat_daftar(): void
    {
        Equipment::factory()->count(3)->create();

        $this->getJson('/api/equipments')->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_admin_menambah_data(): void
    {
        $this->withToken($this->token('admin'))
            ->postJson('/api/equipments', $this->data())
            ->assertCreated();

        $this->assertDatabaseHas('equipments', ['name' => 'Bass']);
    }

    public function test_validasi_gagal(): void
    {
        $this->withToken($this->token('admin'))
            ->postJson('/api/equipments', [])
            ->assertUnprocessable();
    }

    public function test_customer_ditolak(): void
    {
        $this->withToken($this->token('customer'))
            ->postJson('/api/equipments', $this->data())
            ->assertForbidden();
    }

    public function test_data_tidak_ada(): void
    {
        $this->getJson('/api/equipments/999')->assertNotFound();
    }
}