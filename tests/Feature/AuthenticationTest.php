<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_and_authenticates_the_account_immediately(): void
    {
        $email = 'new-user@example.test';
        Mail::fake();

        $this->post(route('register'), [
            'name' => 'New User',
            'email' => $email,
            'password' => 'validPassword123',
            'password_confirmation' => 'validPassword123',
        ])->assertRedirect(route('usaha.create'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'New User',
            'email' => $email,
        ]);
        Mail::assertNothingOutgoing();
    }

    public function test_user_can_log_in_and_log_out(): void
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'existing-user@example.test',
            'password' => 'validPassword123',
        ]);

        $this->post(route('login'), [
            'email' => 'existing-user@example.test',
            'password' => 'validPassword123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_landing_page_shows_login_and_registration_links_to_guests(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false);
    }

    public function test_landing_page_keeps_dashboard_navigation_for_authenticated_users(): void
    {
        $user = User::create([
            'name' => 'Signed In User',
            'email' => 'signed-in@example.test',
            'password' => 'validPassword123',
        ]);

        $this->actingAs($user)
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee('Buka dashboard')
            ->assertDontSee('href="'.route('login').'"', false)
            ->assertDontSee('href="'.route('register').'"', false);
    }

    public function test_login_and_registration_forms_render_password_visibility_toggles(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('data-password-toggle', false)
            ->assertSee('aria-controls="password"', false)
            ->assertSee('data-password-icon="show"', false)
            ->assertSee('data-password-icon="hide"', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('data-password-toggle', false)
            ->assertSee('aria-controls="password"', false)
            ->assertSee('aria-controls="password_confirmation"', false)
            ->assertSee('data-password-icon="show"', false)
            ->assertSee('data-password-icon="hide"', false);
    }
}
