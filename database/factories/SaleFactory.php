<?php

namespace Database\Factories;

use App\Models\Sale;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sale>
 */
class SaleFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\Sale>
     */
    protected $model = Sale::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 50000, 1000000);
        $taxAmount = $subtotal * 0.1; // 10% tax
        $discountAmount = fake()->randomFloat(2, 0, $subtotal * 0.2); // up to 2% discount
        $totalAmount = $subtotal + $taxAmount - $discountAmount;
        $paidAmount = $totalAmount + fake()->randomFloat(2, 0, 50000); // with some change
        
        return [
            'invoice_number' => 'INV-' . fake()->unique()->numerify('########'),
            'sale_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'customer_id' => fake()->optional()->randomElement([null, Customer::factory()]),
            'user_id' => User::factory(),
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => $discountAmount,
            'total_amount' => $totalAmount,
            'payment_method' => fake()->randomElement(['cash', 'transfer', 'card']),
            'paid_amount' => $paidAmount,
            'change_amount' => max(0, $paidAmount - $totalAmount),
            'status' => fake()->randomElement(['completed', 'cancelled', 'refunded']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}