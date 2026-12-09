<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_buyer_can_register_with_a_hashed_password(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Buyer User',
            'email' => 'buyer@example.com',
            'role' => 'buyer',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('buyer.dashboard'));
        $user = User::query()->where('email', 'buyer@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('password', $user->password));
        $this->assertSame('buyer', $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_login_is_not_available_to_non_admin_users(): void
    {
        $user = User::factory()->create(['role' => 'buyer']);

        $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_a_new_buyer_returns_to_checkout_after_registering(): void
    {
        $checkoutUrl = route('checkout.show', 1);

        $this->get($checkoutUrl)->assertRedirect(route('login'));

        $this->post(route('register.store'), [
            'name' => 'Buyer User',
            'email' => 'buyer@example.com',
            'role' => 'buyer',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect($checkoutUrl);
    }

    public function test_freelancer_dashboard_requires_freelancer_role(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer']);

        $this->actingAs($buyer)->get(route('freelancer.dashboard'))->assertForbidden();
    }
}
