<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'Password!2026';

    private function createUser(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'name' => 'Pengguna Test',
            'email' => 'user@example.test',
            'password' => Hash::make(self::PASSWORD),
            'is_active' => true,
            'email_verified_at' => now(),
        ], $attributes));
    }

    public function test_active_user_can_login(): void
    {
        $user = $this->createUser();

        $response = $this
            ->from('/login')
            ->post('/login', [
                'email' => $user->email,
                'password' => self::PASSWORD,
            ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->assertNotNull(
            $user->fresh()->last_login_at
        );

        $this->assertDatabaseHas('login_logs', [
            'user_id' => $user->id,
            'email' => $user->email,
            'is_success' => true,
        ]);
    }

    public function test_user_cannot_login_with_wrong_password(): void
    {
        $user = $this->createUser();

        $response = $this
            ->from('/login')
            ->post('/login', [
                'email' => $user->email,
                'password' => 'PasswordYangSalah!',
            ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->assertDatabaseHas('login_logs', [
            'email' => $user->email,
            'is_success' => false,
            'failure_reason' => 'invalid_credentials',
        ]);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = $this->createUser([
            'email' => 'inactive@example.test',
            'is_active' => false,
        ]);

        $response = $this
            ->from('/login')
            ->post('/login', [
                'email' => $user->email,
                'password' => self::PASSWORD,
            ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->assertDatabaseHas('login_logs', [
            'email' => $user->email,
            'is_success' => false,
            'failure_reason' => 'invalid_credentials',
        ]);
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = $this->createUser();

        $response = $this
            ->actingAs($user)
            ->post('/logout');

        $response->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_login_is_blocked_after_too_many_failed_attempts(): void
    {
        $email = 'limited@example.test';

        $user = $this->createUser([
            'email' => $email,
        ]);

        $rateLimitKey = strtolower($email).'|127.0.0.1';

        RateLimiter::clear($rateLimitKey);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this
                ->from('/login')
                ->post('/login', [
                    'email' => $user->email,
                    'password' => 'PasswordYangSalah!',
                ])
                ->assertSessionHasErrors('email');
        }

        $response = $this
            ->from('/login')
            ->post('/login', [
                'email' => $user->email,
                'password' => self::PASSWORD,
            ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');

        $message = session('errors')->first('email');

        $this->assertStringContainsString(
            'Terlalu banyak percobaan',
            $message
        );

        $this->assertGuest();

        RateLimiter::clear($rateLimitKey);
    }
}