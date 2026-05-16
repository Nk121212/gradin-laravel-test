<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CourierApiTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_can_list_couriers_with_pagination(): void
    {
        Courier::factory()->count(20)->create();

        $response = $this->getJson('/api/couriers');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'links',
                'meta'
            ])
            ->assertJsonCount(15, 'data'); // Default pagination
    }

    public function test_can_search_couriers_by_name_keywords(): void
    {
        Courier::factory()->create(['name' => 'Budiono Hadi Agung']);
        Courier::factory()->create(['name' => 'Siti Aminah']);
        Courier::factory()->create(['name' => 'Agung Prasetyo']);

        // Search "budi agung"
        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Budiono Hadi Agung');
    }

    public function test_can_filter_couriers_by_level(): void
    {
        Courier::factory()->create(['level' => 1]);
        Courier::factory()->create(['level' => 2]);
        Courier::factory()->create(['level' => 3]);
        Courier::factory()->create(['level' => 4]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
            
        $levels = collect($response->json('data'))->pluck('level')->toArray();
        $this->assertContains(2, $levels);
        $this->assertContains(3, $levels);
        $this->assertNotContains(1, $levels);
        $this->assertNotContains(4, $levels);
    }

    public function test_can_sort_couriers_by_name_and_date(): void
    {
        Courier::factory()->create(['name' => 'B', 'registered_at' => '2023-01-01 00:00:00']);
        Courier::factory()->create(['name' => 'A', 'registered_at' => '2023-01-02 00:00:00']);
        Courier::factory()->create(['name' => 'C', 'registered_at' => '2023-01-03 00:00:00']);

        // Default sort: name ASC
        $response = $this->getJson('/api/couriers');
        $this->assertEquals('A', $response->json('data.0.name'));

        // Sort: registered_at ASC
        $response = $this->getJson('/api/couriers?sort=registered_at');
        $this->assertEquals('B', $response->json('data.0.name'));

        // Sort: registered_at DESC
        $response = $this->getJson('/api/couriers?sort=-registered_at');
        $this->assertEquals('C', $response->json('data.0.name'));
    }

    public function test_can_create_courier(): void
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '08123456789',
            'vehicle_type' => 'Motorcycle',
            'level' => 3,
            'address' => 'Jl. Merdeka No. 1',
            'registered_at' => now()->format('Y-m-d H:i:s'),
        ];

        $response = $this->postJson('/api/couriers', $data);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'John Doe');

        $this->assertDatabaseHas('couriers', [
            'email' => 'john@example.com'
        ]);
    }

    public function test_can_update_courier(): void
    {
        $courier = Courier::factory()->create();

        $data = [
            'name' => 'Updated Name',
            'level' => 5,
        ];

        $response = $this->putJson("/api/couriers/{$courier->id}", $data);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Updated Name')
            ->assertJsonPath('data.level', 5);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'Updated Name'
        ]);
    }

    public function test_can_delete_courier(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}");

        $response->assertStatus(200);

        $this->assertDatabaseMissing('couriers', [
            'id' => $courier->id
        ]);
    }

    public function test_store_validation_errors(): void
    {
        $response = $this->postJson('/api/couriers', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone', 'vehicle_type', 'level', 'address', 'registered_at']);
    }
}
