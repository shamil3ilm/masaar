<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Domains\Auth\Models\User;
use App\Domains\Auth\Services\SignInThrottle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * The two endpoints that take credentials have to refuse a flood.
 *
 * Laravel 11 removed `throttle:api` from the default api middleware group, and
 * this application's group prepends CORS and the platform licence and nothing
 * else - so `throttle` applied only where a route asked for it, and of the
 * public routes only /metrics did. Login and register, the two endpoints where
 * an attacker gets something for guessing, had no limit at all: an unlimited
 * number of password attempts per second against a known address, and
 * unlimited account creation.
 *
 * The limits are deliberately low. A client of this API authenticates once and
 * reuses the token until it expires, so no legitimate caller needs more than a
 * few attempts a minute, and nothing about invoice throughput passes through
 * here - submission limits are SubmissionGuard's, per organization, and are
 * not affected by these.
 */
class AuthThrottleTest extends TestCase
{
    use RefreshDatabase;

    public function test_repeated_logins_are_throttled(): void
    {
        User::factory()->create(['email' => 'target@example.test']);

        $statuses = [];

        for ($attempt = 0; $attempt < 25; $attempt++) {
            $statuses[] = $this->postJson('/api/auth/login', [
                'email' => 'target@example.test',
                'password' => 'not-the-password',
            ])->getStatusCode();
        }

        $this->assertContains(
            429,
            $statuses,
            'Twenty-five password attempts in a row were all answered. '
                .'The login endpoint has no rate limit.'
        );
    }

    public function test_repeated_registrations_are_throttled(): void
    {
        // The password breach check (uncompromised()) is a call to an outside
        // range API, up to thirty seconds each. Left real, the 25 requests
        // could outlast the limiter's one-minute window on a slow network and
        // every one was let through: the limit was not tested, the network
        // was. Answered here with no match, so each registration is quick.
        Http::fake(['api.pwnedpasswords.com/*' => Http::response('', 200)]);

        $statuses = [];

        for ($attempt = 0; $attempt < 25; $attempt++) {
            $statuses[] = $this->postJson('/api/auth/register', [
                'name' => 'Flood '.$attempt,
                'email' => "flood{$attempt}@example.test",
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
            ])->getStatusCode();
        }

        $this->assertContains(
            429,
            $statuses,
            'Twenty-five accounts were created in a row without a refusal.'
        );
    }

    /**
     * Counted per account as well as per address: a guesser with a pool of
     * addresses had five tries from each, without end.
     */
    public function test_rotating_addresses_still_locks_the_account(): void
    {
        User::factory()->create(['email' => 'target@example.test']);

        foreach (range(1, SignInThrottle::PER_ACCOUNT) as $address) {
            $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.'.$address])
                ->postJson('/api/auth/login', ['email' => 'target@example.test', 'password' => 'not-the-password'])
                ->assertUnauthorized();
        }

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.7'])
            ->postJson('/api/auth/login', ['email' => 'target@example.test', 'password' => 'password'])
            ->assertStatus(429);
    }

    /**
     * The console counts the same way, and against the same account.
     */
    public function test_the_console_shares_the_account_count(): void
    {
        User::factory()->create(['email' => 'target@example.test']);

        foreach (range(1, SignInThrottle::PER_ACCOUNT) as $address) {
            $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.'.$address])
                ->postJson('/api/auth/login', ['email' => 'target@example.test', 'password' => 'not-the-password']);
        }

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.7'])
            ->post('/login', ['email' => 'target@example.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /**
     * Health probes are unauthenticated reads with their own budget and must
     * not exhaust the login limit for the same IP address.
     */
    public function test_health_probes_spare_login_budget(): void
    {
        User::factory()->create(['email' => 'probe-user@example.test']);

        for ($attempt = 0; $attempt < 25; $attempt++) {
            $this->getJson('/api/health')->assertOk();
        }

        $this->postJson('/api/auth/login', [
            'email' => 'probe-user@example.test',
            'password' => 'password',
        ])->assertSuccessful();
    }

    /**
     * A limit that refused a correct password would lock users out, so the
     * first attempt has to be answered on its merits.
     */
    public function test_a_first_login_still_works(): void
    {
        User::factory()->create(['email' => 'legitimate@example.test']);

        $this->postJson('/api/auth/login', [
            'email' => 'legitimate@example.test',
            'password' => 'password',
        ])->assertSuccessful();
    }
}
