<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $agent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->agent = User::factory()->create(['role' => 'agent']);
    }

    public function test_admin_can_access_report_dashboard()
    {
        $response = $this->actingAs($this->admin)->get(route('reports.index'));
        $response->assertStatus(200);
    }

    public function test_agent_cannot_access_report_dashboard()
    {
        $response = $this->actingAs($this->agent)->get(route('reports.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_view_property_report()
    {
        Property::factory()->count(5)->create();

        $response = $this->actingAs($this->admin)->get(route('reports.properties'));
        $response->assertStatus(200);
    }

    public function test_admin_can_view_sales_report()
    {
        Transaction::factory()->count(3)->sale()->paid()->create();

        $response = $this->actingAs($this->admin)->get(route('reports.sales'));
        $response->assertStatus(200);
    }

    public function test_admin_can_view_rental_report()
    {
        Transaction::factory()->count(3)->rental()->paid()->create();

        $response = $this->actingAs($this->admin)->get(route('reports.rentals'));
        $response->assertStatus(200);
    }

    public function test_admin_can_view_revenue_report()
    {
        Transaction::factory()->count(5)->paid()->create([
            'transaction_date' => Carbon::now(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('reports.revenue'));
        $response->assertStatus(200);
    }

    public function test_admin_can_download_properties_pdf()
    {
        Property::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('reports.export.properties.pdf'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_sales_report_filters_by_period()
    {
        Transaction::factory()->count(2)->sale()->paid()->create([
            'transaction_date' => Carbon::now()->subMonth(),
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('reports.sales', ['period' => 'monthly']));

        $response->assertStatus(200);
    }
}
