<?php

namespace Database\Factories;

use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourierFactory extends Factory
{
    public function definition(): array
    {
        $vehicleType = fake()->randomElement(Courier::VEHICLE_TYPES);

        return [
            'name' => fake()->name(),
            'phone' => fake()->unique()->numerify('081#########'),
            'email' => fake()->unique()->safeEmail(),
            'identity_number' => fake()->unique()->numerify('################'),
            'address' => fake()->address(),
            'vehicle_type' => $vehicleType,
            'vehicle_plate' => $vehicleType === 'bicycle'
                ? null
                : strtoupper(fake()->unique()->bothify('B #### ??')),
            'level' => fake()->numberBetween(Courier::LEVEL_MIN, Courier::LEVEL_MAX),
            'status' => 'active',
        ];
    }
}
