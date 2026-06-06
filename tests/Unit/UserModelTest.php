<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_check_if_user_is_admin()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $agent = User::factory()->create(['role' => 'agent']);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($agent->isAdmin());
    }

    public function test_it_can_check_if_user_is_agent()
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->assertTrue($agent->isAgent());
        $this->assertFalse($admin->isAgent());
    }

    public function test_it_scopes_admin_users()
    {
        User::factory()->count(2)->create(['role' => 'admin']);
        User::factory()->count(3)->create(['role' => 'agent']);

        $this->assertEquals(2, User::admins()->count());
        $this->assertEquals(3, User::agents()->count());
    }
}
