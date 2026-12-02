<?php

namespace Tests\Unit;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CourierTest extends TestCase
{
    use RefreshDatabase;

    public function test_courier_has_expected_fillable_attributes(): void
    {
        $courier = new Courier;

        $this->assertSame([
            'name',
            'phone',
            'email',
            'identity_number',
            'address',
            'vehicle_type',
            'vehicle_plate',
            'level',
            'status',
        ], $courier->getFillable());
    }

    public function test_courier_casts_level_to_integer(): void
    {
        $courier = Courier::factory()->create(['level' => '4']);

        $this->assertIsInt($courier->level);
        $this->assertSame(4, $courier->level);
    }

    public function test_search_scope_matches_non_adjacent_name_tokens(): void
    {
        $target = Courier::factory()->create(['name' => 'Budiono Hadi Agung']);
        Courier::factory()->create(['name' => 'Budi Santoso']);
        Courier::factory()->create(['name' => 'Agung Wijaya']);

        $results = Courier::query()->search('budi agung')->pluck('id')->all();

        $this->assertSame([$target->id], $results);
    }

    public function test_filter_by_levels_scope_handles_comma_separated_and_array_inputs(): void
    {
        Courier::factory()->create(['level' => 1]);
        $levelTwo = Courier::factory()->create(['level' => 2]);
        $levelThree = Courier::factory()->create(['level' => 3]);
        Courier::factory()->create(['level' => 5]);

        $fromString = Courier::query()->filterByLevels('2,3')->pluck('id')->all();
        $fromArray = Courier::query()->filterByLevels([2, 3])->pluck('id')->all();

        $this->assertEqualsCanonicalizing([$levelTwo->id, $levelThree->id], $fromString);
        $this->assertEqualsCanonicalizing([$levelTwo->id, $levelThree->id], $fromArray);
    }

    public function test_sort_by_option_scope_defaults_to_name_and_supports_created_at_override(): void
    {
        $charlie = Courier::factory()->create([
            'name' => 'Charlie',
            'created_at' => Carbon::parse('2026-01-03 10:00:00'),
        ]);
        $alpha = Courier::factory()->create([
            'name' => 'Alpha',
            'created_at' => Carbon::parse('2026-01-02 10:00:00'),
        ]);
        $bravo = Courier::factory()->create([
            'name' => 'Bravo',
            'created_at' => Carbon::parse('2026-01-01 10:00:00'),
        ]);

        $defaultOrder = Courier::query()->sortByOption(null)->pluck('id')->all();
        $createdAtDesc = Courier::query()->sortByOption('created_at')->pluck('id')->all();
        $createdAtAsc = Courier::query()->sortByOption('created_at', 'asc')->pluck('id')->all();

        $this->assertSame([$alpha->id, $bravo->id, $charlie->id], $defaultOrder);
        $this->assertSame([$charlie->id, $alpha->id, $bravo->id], $createdAtDesc);
        $this->assertSame([$bravo->id, $alpha->id, $charlie->id], $createdAtAsc);
    }
}
