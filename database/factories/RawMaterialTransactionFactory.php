<?php

namespace Database\Factories;

use App\Models\RawMaterialTransaction;
use App\Models\RawMaterial;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RawMaterialTransaction>
 */
class RawMaterialTransactionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\RawMaterialTransaction>
     */
    protected $model = RawMaterialTransaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['in', 'out']);
        $quantity = fake()->randomFloat(2, 1, 100);
        $unitPrice = $type === 'in' ? fake()->randomFloat(2, 1000, 50000) : null;
        
        return [
            'raw_material_id' => RawMaterial::factory(),
            'type' => $type,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_price' => $unitPrice ? $quantity * $unitPrice : null,
            'supplier_id' => $type === 'in' ? Supplier::factory() : null,
            'notes' => fake()->sentence(),
            'transaction_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'user_id' => User::factory(),
        ];
    }
}