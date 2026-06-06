<?php

namespace Tests\Unit;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_generate_formatted_price()
    {
        $property = Property::factory()->create(['price' => 100000000]);
        $this->assertEquals('RWF 100,000,000', $property->formatted_price);
    }

    public function test_it_can_generate_image_url_without_image()
    {
        $property = Property::factory()->create(['image' => null]);
        $this->assertStringContainsString('images/no-image.svg', $property->image_url);
    }

    public function test_it_can_generate_image_url_with_image()
    {
        $property = Property::factory()->create(['image' => 'test.jpg']);
        $this->assertStringContainsString('storage/properties/test.jpg', $property->image_url);
    }

    public function test_it_scopes_available_properties()
    {
        Property::factory()->count(3)->available()->create();
        Property::factory()->sold()->create();

        $this->assertEquals(3, Property::available()->count());
    }

    public function test_it_scopes_sold_properties()
    {
        Property::factory()->count(2)->sold()->create();
        Property::factory()->available()->create();

        $this->assertEquals(2, Property::sold()->count());
    }

    public function test_it_scopes_by_type()
    {
        Property::factory()->count(3)->create(['type' => 'House']);
        Property::factory()->count(2)->create(['type' => 'Apartment']);

        $this->assertEquals(3, Property::ofType('House')->count());
        $this->assertEquals(2, Property::ofType('Apartment')->count());
    }

    public function test_it_scopes_by_price_range()
    {
        Property::factory()->create(['price' => 50000000]);
        Property::factory()->create(['price' => 100000000]);
        Property::factory()->create(['price' => 200000000]);

        $this->assertEquals(2, Property::priceRange(50000000, 150000000)->count());
    }

    public function test_it_has_transactions_relationship()
    {
        $property = Property::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $property->transactions());
    }
}
