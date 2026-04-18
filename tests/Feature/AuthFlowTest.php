<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_using_email_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'phone' => '081200000001',
            'email' => 'admin@example.com',
            'password' => 'secret123',
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'login' => $admin->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_user_can_login_using_phone_and_is_redirected_to_user_dashboard(): void
    {
        $user = User::factory()->create([
            'phone' => '081200000002',
            'email' => 'user@example.com',
            'password' => 'secret123',
            'role' => 'user',
        ]);

        $response = $this->post('/login', [
            'login' => $user->phone,
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/user/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_route_rejects_regular_user(): void
    {
        $user = User::factory()->create([
            'phone' => '081200000003',
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertForbidden();
    }

    public function test_user_dashboard_rejects_admin(): void
    {
        $admin = User::factory()->create([
            'phone' => '081200000004',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/user/dashboard');

        $response->assertForbidden();
    }
}
