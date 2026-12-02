<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CourierApiTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Budiono Hadi Agung',
            'phone' => '081234567890',
            'email' => 'budiono@example.com',
            'identity_number' => '3201012345670001',
            'address' => 'Jl. Sudirman No. 10, Jakarta Pusat',
            'vehicle_type' => 'motorcycle',
            'vehicle_plate' => 'B 1234 ABC',
            'level' => 3,
            'status' => 'active',
        ], $overrides);
    }

    public function test_index_returns_paginated_couriers_sorted_by_name_by_default(): void
    {
        Courier::factory()->create(['name' => 'Zaki Pratama']);
        Courier::factory()->create(['name' => 'Andi Wijaya']);
        Courier::factory()->create(['name' => 'Budi Santoso']);
        Courier::factory()->count(15)->create(['name' => 'Mawar Melati']);

        $response = $this->getJson('/api/couriers');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'phone',
                        'email',
                        'identity_number',
                        'address',
                        'vehicle_type',
                        'vehicle_plate',
                        'level',
                        'status',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ])
            ->assertJsonPath('meta.per_page', 15)
            ->assertJsonPath('meta.total', 18)
            ->assertJsonCount(15, 'data')
            ->assertJsonPath('data.0.name', 'Andi Wijaya')
            ->assertJsonPath('data.1.name', 'Budi Santoso');
    }

    public function test_index_can_sort_by_registration_date_overriding_default_sort(): void
    {
        $oldest = Courier::factory()->create([
            'name' => 'Zulham',
            'created_at' => Carbon::parse('2026-01-01 08:00:00'),
        ]);
        $middle = Courier::factory()->create([
            'name' => 'Andi',
            'created_at' => Carbon::parse('2026-01-05 08:00:00'),
        ]);
        $newest = Courier::factory()->create([
            'name' => 'Budi',
            'created_at' => Carbon::parse('2026-01-10 08:00:00'),
        ]);

        $descResponse = $this->getJson('/api/couriers?sort=created_at');
        $descResponse->assertOk();
        $this->assertSame(
            [$newest->id, $middle->id, $oldest->id],
            array_column($descResponse->json('data'), 'id')
        );

        $ascResponse = $this->getJson('/api/couriers?sort=created_at&direction=asc');
        $ascResponse->assertOk();
        $this->assertSame(
            [$oldest->id, $middle->id, $newest->id],
            array_column($ascResponse->json('data'), 'id')
        );
    }

    public function test_index_can_search_couriers_matching_multi_word_names(): void
    {
        $target = Courier::factory()->create(['name' => 'Budiono Hadi Agung']);
        Courier::factory()->create(['name' => 'Budi Santoso']);
        Courier::factory()->create(['name' => 'Agung Nugroho']);

        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $target->id)
            ->assertJsonPath('data.0.name', 'Budiono Hadi Agung');
    }

    public function test_index_can_filter_couriers_by_levels(): void
    {
        Courier::factory()->create(['level' => 1]);
        $levelTwo = Courier::factory()->create(['level' => 2]);
        $levelThree = Courier::factory()->create(['level' => 3]);
        Courier::factory()->create(['level' => 4]);
        Courier::factory()->create(['level' => 5]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response->assertOk()->assertJsonCount(2, 'data');

        $returnedIds = array_column($response->json('data'), 'id');
        $this->assertEqualsCanonicalizing([$levelTwo->id, $levelThree->id], $returnedIds);
    }

    public function test_index_can_combine_search_level_filter_and_sort(): void
    {
        $olderMatch = Courier::factory()->create([
            'name' => 'Budiono Agung Pertama',
            'level' => 2,
            'created_at' => Carbon::parse('2026-01-01 10:00:00'),
        ]);
        $newerMatch = Courier::factory()->create([
            'name' => 'Agung Budiono Kedua',
            'level' => 3,
            'created_at' => Carbon::parse('2026-01-02 10:00:00'),
        ]);
        Courier::factory()->create([
            'name' => 'Budiono Agung Level 5',
            'level' => 5,
        ]);

        $response = $this->getJson('/api/couriers?search=budi+agung&level=2,3&sort=created_at&direction=desc');

        $response->assertOk()->assertJsonCount(2, 'data');
        $this->assertSame(
            [$newerMatch->id, $olderMatch->id],
            array_column($response->json('data'), 'id')
        );
    }

    public function test_show_returns_all_courier_data(): void
    {
        $courier = Courier::factory()->create([
            'name' => 'Rizky Ramadhan',
            'phone' => '081298765432',
            'email' => 'rizky@example.com',
            'identity_number' => '3201012345670099',
            'address' => 'Jl. Merdeka No. 5, Bandung',
            'vehicle_type' => 'van',
            'vehicle_plate' => 'D 9876 XYZ',
            'level' => 4,
            'status' => 'active',
        ]);

        $response = $this->getJson("/api/couriers/{$courier->id}");

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'id' => $courier->id,
                    'name' => 'Rizky Ramadhan',
                    'phone' => '081298765432',
                    'email' => 'rizky@example.com',
                    'identity_number' => '3201012345670099',
                    'address' => 'Jl. Merdeka No. 5, Bandung',
                    'vehicle_type' => 'van',
                    'vehicle_plate' => 'D 9876 XYZ',
                    'level' => 4,
                    'status' => 'active',
                ],
            ]);
    }

    public function test_show_returns_not_found_for_missing_courier(): void
    {
        $this->getJson('/api/couriers/99999')->assertNotFound();
    }

    public function test_store_creates_courier_and_persists_to_database(): void
    {
        $payload = $this->validPayload();

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.name', $payload['name'])
            ->assertJsonPath('data.level', 3)
            ->assertJsonPath('data.status', 'active');

        $this->assertDatabaseHas('couriers', [
            'name' => $payload['name'],
            'phone' => $payload['phone'],
            'email' => $payload['email'],
            'identity_number' => $payload['identity_number'],
            'vehicle_type' => $payload['vehicle_type'],
            'vehicle_plate' => $payload['vehicle_plate'],
            'level' => 3,
            'status' => 'active',
        ]);
    }

    public function test_store_allows_bicycle_without_vehicle_plate(): void
    {
        $payload = $this->validPayload([
            'vehicle_type' => 'bicycle',
            'vehicle_plate' => null,
        ]);

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.vehicle_type', 'bicycle')
            ->assertJsonPath('data.vehicle_plate', null);

        $this->assertDatabaseHas('couriers', [
            'identity_number' => $payload['identity_number'],
            'vehicle_type' => 'bicycle',
            'vehicle_plate' => null,
        ]);
    }

    #[DataProvider('invalidStorePayloads')]
    public function test_store_validates_invalid_inputs(array $overrides, string $invalidField): void
    {
        $payload = $this->validPayload($overrides);

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([$invalidField]);

        $this->assertDatabaseCount('couriers', 0);
    }

    public static function invalidStorePayloads(): array
    {
        return [
            'missing name' => [['name' => ''], 'name'],
            'short name' => [['name' => 'A'], 'name'],
            'invalid phone' => [['phone' => '12345'], 'phone'],
            'invalid email' => [['email' => 'not-an-email'], 'email'],
            'invalid identity_number length' => [['identity_number' => '123456'], 'identity_number'],
            'non-numeric identity_number' => [['identity_number' => '320101234567ABCD'], 'identity_number'],
            'short address' => [['address' => 'Jl'], 'address'],
            'invalid vehicle_type' => [['vehicle_type' => 'helicopter'], 'vehicle_type'],
            'missing vehicle_plate for motorcycle' => [['vehicle_type' => 'motorcycle', 'vehicle_plate' => null], 'vehicle_plate'],
            'level below minimum' => [['level' => 0], 'level'],
            'level above maximum' => [['level' => 6], 'level'],
            'non-integer level' => [['level' => 'high'], 'level'],
            'invalid status' => [['status' => 'retired'], 'status'],
        ];
    }

    public function test_store_rejects_duplicate_unique_fields(): void
    {
        $existing = Courier::factory()->create([
            'phone' => '081234567890',
            'email' => 'duplicate@example.com',
            'identity_number' => '3201012345670001',
            'vehicle_type' => 'motorcycle',
            'vehicle_plate' => 'B 1234 ABC',
        ]);

        $payload = $this->validPayload([
            'phone' => $existing->phone,
            'email' => $existing->email,
            'identity_number' => $existing->identity_number,
            'vehicle_plate' => $existing->vehicle_plate,
        ]);

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['phone', 'email', 'identity_number', 'vehicle_plate']);
    }

    public function test_update_modifies_courier_and_persists_to_database(): void
    {
        $courier = Courier::factory()->create([
            'name' => 'Old Name',
            'level' => 1,
            'status' => 'active',
        ]);

        $payload = $this->validPayload([
            'name' => 'Updated Courier Name',
            'phone' => '081399887766',
            'email' => 'updated@example.com',
            'identity_number' => '3201012345670088',
            'address' => 'Jl. Gatot Subroto No. 25, Jakarta',
            'vehicle_type' => 'car',
            'vehicle_plate' => 'B 8888 XYZ',
            'level' => 5,
            'status' => 'inactive',
        ]);

        $response = $this->putJson("/api/couriers/{$courier->id}", $payload);

        $response->assertOk()
            ->assertJsonPath('data.name', 'Updated Courier Name')
            ->assertJsonPath('data.level', 5)
            ->assertJsonPath('data.status', 'inactive');

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'Updated Courier Name',
            'phone' => '081399887766',
            'level' => 5,
            'status' => 'inactive',
        ]);
    }

    public function test_update_supports_partial_patch_and_ignores_own_unique_values(): void
    {
        $courier = Courier::factory()->create([
            'name' => 'Budiono Hadi Agung',
            'vehicle_type' => 'motorcycle',
            'vehicle_plate' => 'B 4321 DEF',
            'level' => 2,
        ]);

        $response = $this->patchJson("/api/couriers/{$courier->id}", [
            'phone' => $courier->phone,
            'level' => 4,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.level', 4)
            ->assertJsonPath('data.name', 'Budiono Hadi Agung');

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'phone' => $courier->phone,
            'level' => 4,
        ]);
    }

    public function test_update_rejects_invalid_and_duplicate_inputs(): void
    {
        $other = Courier::factory()->create(['phone' => '081211112222']);
        $courier = Courier::factory()->create(['level' => 2]);

        $response = $this->patchJson("/api/couriers/{$courier->id}", [
            'phone' => $other->phone,
            'level' => 7,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['phone', 'level']);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'level' => 2,
        ]);
    }

    public function test_destroy_deletes_courier_from_database(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('couriers', ['id' => $courier->id]);
    }

    public function test_destroy_returns_not_found_for_missing_courier(): void
    {
        $this->deleteJson('/api/couriers/99999')->assertNotFound();
    }
}
