<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\Product>
     */
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'sku' => fake()->unique()->regexify('[A-Z]{2}-[A-Z]{3}-[0-9]{3}'),
            'barcode' => fake()->unique()->ean13(),
            'description' => fake()->sentence(),
            'category_id' => Category::factory(),
            'color' => fake()->colorName(),
            'size' => fake()->randomElement(['1L', '5L', '20L', '1kg', '2.5kg']),
            'selling_price' => fake()->randomFloat(2, 10000, 500000),
            'purchase_price' => fake()->randomFloat(2, 5000, 400000),
            'current_stock' => fake()->numberBetween(0, 100),
            'minimum_stock' => fake()->numberBetween(5, 20),
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }
}