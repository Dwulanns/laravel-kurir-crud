<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CourierWebTest extends TestCase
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

    public function test_index_view_renders_paginated_couriers_sorted_by_name(): void
    {
        Courier::factory()->create(['name' => 'Zaki Pratama']);
        Courier::factory()->create(['name' => 'Andi Wijaya']);

        $response = $this->get('/couriers');

        $response->assertOk()
            ->assertViewIs('couriers.index')
            ->assertSeeInOrder(['Andi Wijaya', 'Zaki Pratama']);
    }

    public function test_index_view_supports_sort_search_and_level_filters(): void
    {
        Courier::factory()->create([
            'name' => 'Budiono Hadi Agung',
            'level' => 2,
            'created_at' => Carbon::parse('2026-01-01 10:00:00'),
        ]);
        Courier::factory()->create([
            'name' => 'Budi Santoso',
            'level' => 2,
        ]);
        Courier::factory()->create([
            'name' => 'Budiono Agung Level 5',
            'level' => 5,
        ]);

        $response = $this->get('/couriers?search=budi+agung&level=2,3&sort=created_at&direction=desc');

        $response->assertOk()
            ->assertSee('Budiono Hadi Agung')
            ->assertDontSee('Budi Santoso')
            ->assertDontSee('Budiono Agung Level 5');
    }

    public function test_create_view_renders_form(): void
    {
        $this->get('/couriers/create')
            ->assertOk()
            ->assertViewIs('couriers.create')
            ->assertSee('Save Courier');
    }

    public function test_store_persists_courier_and_redirects(): void
    {
        $payload = $this->validPayload();

        $response = $this->post('/couriers', $payload);

        $response->assertRedirect(route('couriers.index'));
        $this->assertDatabaseHas('couriers', [
            'name' => $payload['name'],
            'phone' => $payload['phone'],
            'identity_number' => $payload['identity_number'],
            'level' => 3,
        ]);
    }

    public function test_store_validates_invalid_input_on_web_form(): void
    {
        $response = $this->from('/couriers/create')->post('/couriers', $this->validPayload([
            'level' => 9,
            'phone' => 'invalid',
        ]));

        $response->assertRedirect('/couriers/create')
            ->assertSessionHasErrors(['level', 'phone']);

        $this->assertDatabaseCount('couriers', 0);
    }

    public function test_show_view_displays_all_courier_details(): void
    {
        $courier = Courier::factory()->create([
            'name' => 'Rizky Ramadhan',
            'identity_number' => '3201012345670099',
            'address' => 'Jl. Merdeka No. 5, Bandung',
            'vehicle_plate' => 'D 9876 XYZ',
        ]);

        $this->get("/couriers/{$courier->id}")
            ->assertOk()
            ->assertViewIs('couriers.show')
            ->assertSee('Rizky Ramadhan')
            ->assertSee('3201012345670099')
            ->assertSee('Jl. Merdeka No. 5, Bandung')
            ->assertSee('D 9876 XYZ');
    }

    public function test_edit_view_renders_form(): void
    {
        $courier = Courier::factory()->create();

        $this->get("/couriers/{$courier->id}/edit")
            ->assertOk()
            ->assertViewIs('couriers.edit')
            ->assertSee($courier->name);
    }

    public function test_update_modifies_courier_and_redirects(): void
    {
        $courier = Courier::factory()->create(['name' => 'Old Name', 'level' => 1]);
        $payload = $this->validPayload(['name' => 'New Name', 'level' => 5]);

        $response = $this->put("/couriers/{$courier->id}", $payload);

        $response->assertRedirect(route('couriers.show', $courier));
        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'New Name',
            'level' => 5,
        ]);
    }

    public function test_destroy_deletes_courier_from_database_and_redirects(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->delete("/couriers/{$courier->id}");

        $response->assertRedirect(route('couriers.index'));
        $this->assertDatabaseMissing('couriers', ['id' => $courier->id]);
    }
}
