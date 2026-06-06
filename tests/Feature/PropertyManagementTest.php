<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $agent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->agent = User::factory()->create([
            'role' => 'agent',
        ]);
    }

    public function test_authenticated_users_can_view_properties_list()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('properties.index'));

        $response->assertStatus(200);
        $response->assertViewIs('properties.index');
    }

    public function test_unauthenticated_users_cannot_view_properties()
    {
        $response = $this->get(route('properties.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_can_create_a_property()
    {
        $propertyData = [
            'title' => 'Test Property',
            'type' => 'House',
            'price' => 100000000,
            'location' => 'Kacyiru, Kigali',
            'description' => 'A beautiful test property',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'size' => 200,
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('properties.store'), $propertyData);

        $response->assertRedirect(route('properties.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('properties', [
            'title' => 'Test Property',
            'location' => 'Kacyiru, Kigali',
            'status' => 'Available',
        ]);
    }

    public function test_can_update_a_property()
    {
        $property = Property::factory()->create();

        $updatedData = [
            'title' => 'Updated Property Title',
            'type' => $property->type,
            'price' => $property->price,
            'location' => $property->location,
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('properties.update', $property), $updatedData);

        $response->assertRedirect(route('properties.index'));
        $this->assertDatabaseHas('properties', [
            'property_id' => $property->property_id,
            'title' => 'Updated Property Title',
        ]);
    }

    public function test_can_delete_a_property()
    {
        $property = Property::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete(route('properties.destroy', $property));

        $response->assertRedirect(route('properties.index'));
        $this->assertDatabaseMissing('properties', [
            'property_id' => $property->property_id,
        ]);
    }

    public function test_property_validation_rules_are_enforced()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('properties.store'), [
                'title' => '',
                'type' => '',
                'price' => 'not-a-number',
                'location' => '',
            ]);

        $response->assertSessionHasErrors(['title', 'type', 'price', 'location']);
    }

    public function test_can_filter_properties_by_type()
    {
        Property::factory(5)->create(['type' => 'House']);
        Property::factory(3)->create(['type' => 'Apartment']);

        $response = $this->actingAs($this->admin)
            ->get(route('properties.index', ['type' => 'House']));

        $response->assertStatus(200);
    }

    public function test_agents_can_manage_properties()
    {
        $propertyData = [
            'title' => 'Agent Property',
            'type' => 'Villa',
            'price' => 200000000,
            'location' => 'Remera, Kigali',
        ];

        $response = $this->actingAs($this->agent)
            ->post(route('properties.store'), $propertyData);

        $response->assertRedirect(route('properties.index'));
    }
}
