<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Property;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Transaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'property_id' => Property::factory(),
            'transaction_type' => fake()->randomElement(['Sale', 'Rental']),
            'amount' => fake()->numberBetween(1000000, 200000000),
            'transaction_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'payment_status' => fake()->randomElement(['Paid', 'Pending']),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the transaction is a sale.
     */
    public function sale(): static
    {
        return $this->state(fn(array $attributes) => [
            'transaction_type' => 'Sale',
        ]);
    }

    /**
     * Indicate that the transaction is a rental.
     */
    public function rental(): static
    {
        return $this->state(fn(array $attributes) => [
            'transaction_type' => 'Rental',
        ]);
    }

    /**
     * Indicate that the payment is paid.
     */
    public function paid(): static
    {
        return $this->state(fn(array $attributes) => [
            'payment_status' => 'Paid',
        ]);
    }
}
