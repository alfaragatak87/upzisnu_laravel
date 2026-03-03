<?php

namespace Tests\Feature\Auth;

use App\Models\GkoinDusun;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_admin_user_is_redirected_to_admin_dashboard_from_dashboard(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
            'gkoin_dusun_id' => null,
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertRedirect('/admin/dashboard');
    }

    public function test_petugas_user_is_redirected_to_petugas_setoran_from_dashboard(): void
    {
        $dusun = GkoinDusun::create([
            'nama' => 'Krajan 1',
            'is_active' => true,
        ]);

        $petugas = User::factory()->create([
            'is_admin' => false,
            'gkoin_dusun_id' => $dusun->id,
        ]);

        $response = $this->actingAs($petugas)->get('/dashboard');

        $response->assertRedirect('/petugas/setoran');
    }

    public function test_petugas_can_login_using_username_without_domain(): void
    {
        $dusun = GkoinDusun::create([
            'nama' => 'Krajan 2',
            'is_active' => true,
        ]);

        $petugas = User::factory()->create([
            'email' => 'petugas-krajan-2@upzisnu.local',
            'password' => '12345678',
            'is_admin' => false,
            'gkoin_dusun_id' => $dusun->id,
        ]);

        $response = $this->post('/login', [
            'email' => 'petugas-krajan-2',
            'password' => '12345678',
        ]);

        $this->assertAuthenticatedAs($petugas);
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => 'password123',
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $this->assertGuest();
    }

    public function test_user_with_must_change_password_flag_is_redirected_to_force_password_page(): void
    {
        $user = User::factory()->create([
            'email' => 'mustchange@example.com',
            'password' => 'password123',
            'must_change_password' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('password.force.edit'));
    }
}
