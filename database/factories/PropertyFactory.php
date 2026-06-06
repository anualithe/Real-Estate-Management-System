<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Property>
 */
class PropertyFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Property::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['House', 'Apartment', 'Villa', 'Commercial Building', 'Land'];
        $locations = [
            'Kacyiru, Kigali',
            'Kimihurura, Kigali',
            'Remera, Kigali',
            'Nyarutarama, Kigali',
            'Gaculiro, Kigali',
            'Gisozi, Kigali',
            'Kicukiro, Kigali',
            'Kanombe, Kigali',
            'Kibagabaga, Kigali',
            'Jabana, Gasabo',
            'Rutunga, Gasabo',
            'Bumbogo, Gasabo',
            'Gatsata, Gasabo',
            'Nduba, Gasabo',
        ];

        return [
            'property_code' => 'PROP-' . strtoupper(Str::random(8)),
            'title' => fake()->words(3, true) . ' ' . fake()->randomElement(['Property', 'Home', 'Estate', 'Residence', 'Unit']),
            'type' => fake()->randomElement($types),
            'price' => fake()->numberBetween(50000000, 500000000),
            'location' => fake()->randomElement($locations),
            'description' => fake()->paragraphs(3, true),
            'bedrooms' => fake()->numberBetween(1, 6),
            'bathrooms' => fake()->numberBetween(1, 4),
            'size' => fake()->numberBetween(50, 500),
            'status' => fake()->randomElement(['Available', 'Sold', 'Rented']),
            'image' => null,
        ];
    }

    /**
     * Indicate that the property is available.
     */
    public function available(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'Available',
        ]);
    }

    /**
     * Indicate that the property is sold.
     */
    public function sold(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'Sold',
        ]);
    }
}
