<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Client::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['House', 'Apartment', 'Villa', 'Commercial Building', 'Land'];

        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+250 7' . fake()->numberBetween(20, 30) . ' ' . fake()->numberBetween(100, 999) . ' ' . fake()->numberBetween(100, 999),
            'address' => fake()->randomElement([
                'KG ' . fake()->numberBetween(1, 500) . ' St, Kigali',
                'KN ' . fake()->numberBetween(1, 500) . ' Ave, Kigali',
                'KK ' . fake()->numberBetween(1, 500) . ' Rd, Kigali',
                'Gasabo District, Kigali',
                'Kicukiro District, Kigali',
                'Nyarugenge District, Kigali',
            ]),
            'preferred_property_type' => fake()->randomElement($types),
            'budget' => fake()->numberBetween(50000000, 500000000),
        ];
    }
}
