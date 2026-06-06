<?php

namespace Tests\Unit;

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_generate_formatted_budget()
    {
        $client = Client::factory()->create(['budget' => 100000000]);
        $this->assertEquals('RWF 100,000,000', $client->formatted_budget);
    }

    public function test_it_returns_na_for_null_budget()
    {
        $client = Client::factory()->create(['budget' => null]);
        $this->assertEquals('N/A', $client->formatted_budget);
    }

    public function test_it_has_transactions_relationship()
    {
        $client = Client::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $client->transactions());
    }
}
