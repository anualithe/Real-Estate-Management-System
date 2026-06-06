<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Property;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Client $client;
    private Property $property;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['role' => 'admin']);
        $this->client = Client::factory()->create();
        $this->property = Property::factory()->create(['status' => 'Available']);
    }

    public function test_can_create_a_sale_transaction()
    {
        $transactionData = [
            'client_id' => $this->client->client_id,
            'property_id' => $this->property->property_id,
            'transaction_type' => 'Sale',
            'amount' => $this->property->price,
            'transaction_date' => Carbon::now()->format('Y-m-d'),
            'payment_status' => 'Paid',
        ];

        $response = $this->actingAs($this->user)
            ->post(route('transactions.store'), $transactionData);

        $response->assertRedirect(route('transactions.index'));

        // Assert property status changed to Sold
        $this->assertDatabaseHas('properties', [
            'property_id' => $this->property->property_id,
            'status' => 'Sold',
        ]);
    }

    public function test_can_create_a_rental_transaction()
    {
        $transactionData = [
            'client_id' => $this->client->client_id,
            'property_id' => $this->property->property_id,
            'transaction_type' => 'Rental',
            'amount' => $this->property->price,
            'transaction_date' => Carbon::now()->format('Y-m-d'),
            'payment_status' => 'Pending',
        ];

        $response = $this->actingAs($this->user)
            ->post(route('transactions.store'), $transactionData);

        $response->assertRedirect(route('transactions.index'));

        // Assert property status changed to Rented
        $this->assertDatabaseHas('properties', [
            'property_id' => $this->property->property_id,
            'status' => 'Rented',
        ]);
    }

    public function test_cannot_create_transaction_for_sold_property()
    {
        $soldProperty = Property::factory()->create(['status' => 'Sold']);

        $transactionData = [
            'client_id' => $this->client->client_id,
            'property_id' => $soldProperty->property_id,
            'transaction_type' => 'Sale',
            'amount' => $soldProperty->price,
            'transaction_date' => Carbon::now()->format('Y-m-d'),
            'payment_status' => 'Paid',
        ];

        $response = $this->actingAs($this->user)
            ->post(route('transactions.store'), $transactionData);

        $response->assertSessionHasErrors(['property_id']);
    }

    public function test_transaction_validation_rules_are_enforced()
    {
        $response = $this->actingAs($this->user)
            ->post(route('transactions.store'), [
                'client_id' => '',
                'property_id' => '',
                'transaction_type' => 'Invalid',
                'amount' => -100,
                'transaction_date' => '',
            ]);

        $response->assertSessionHasErrors(['client_id', 'property_id', 'transaction_type', 'amount', 'transaction_date']);
    }

    public function test_can_filter_transactions_by_type()
    {
        Transaction::factory(3)->sale()->create();
        Transaction::factory(2)->rental()->create();

        $response = $this->actingAs($this->user)
            ->get(route('transactions.index', ['transaction_type' => 'Sale']));

        $response->assertStatus(200);
    }
}
