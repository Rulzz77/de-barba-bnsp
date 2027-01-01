<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_always_creates_a_customer_account(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'new-customer@example.test',
            'phone' => '08123456789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            // Field tambahan ini harus diabaikan; pengguna publik tidak boleh memilih role.
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('bookings.index'));

        $user = User::query()->where('email', 'new-customer@example.test')->firstOrFail();

        self::assertSame('customer', $user->role);
        self::assertTrue(Hash::check('password123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin Uji',
            'email' => 'admin-login@example.test',
            'phone' => '0800',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin-login@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->post(route('login.store'), [
            'email' => 'unknown@example.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
