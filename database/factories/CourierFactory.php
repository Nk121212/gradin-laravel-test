<?php

namespace Database\Factories;

use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Courier>
 */
class CourierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'vehicle_type' => $this->faker->randomElement(['Motorcycle', 'Car', 'Van', 'Truck']),
            'level' => $this->faker->numberBetween(1, 5),
            'address' => $this->faker->address(),
            'is_active' => $this->faker->boolean(80),
            'registered_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
