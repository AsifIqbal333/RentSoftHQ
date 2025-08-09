<?php

namespace Database\Factories;

use App\Enums\PropertyType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = PropertyType::cases();
        return [
            'type' => $types[array_rand($types)]->value,
            'house_no' => fake()->numberBetween(100, 750),
            'location' => fake()->city(),
            'note' => fake()->paragraph(),
            'rent' => fake()->numberBetween(1000, 1500),
            // 'image' => 'assets/android-chrome-192x192.png'
        ];
    }
}
