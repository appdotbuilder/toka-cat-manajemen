<?php

namespace Database\Factories;

use App\Models\RawMaterial;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RawMaterial>
 */
class RawMaterialFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\RawMaterial>
     */
    protected $model = RawMaterial::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'unit_id' => Unit::factory(),
            'current_stock' => fake()->randomFloat(2, 0, 1000),
            'minimum_stock' => fake()->randomFloat(2, 10, 100),
            'purchase_price' => fake()->randomFloat(2, 1000, 100000),
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }
}