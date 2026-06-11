<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthRateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_rate_limited(): void
    {
        RateLimiter::clear('api-auth');

        for ($i = 0; $i < 10; $i++) {
            $this->apiPost('/auth/login', [
                'email' => 'nobody@studyhelpers.test',
                'password' => 'wrong',
            ]);
        }

        $this->apiPost('/auth/login', [
            'email' => 'nobody@studyhelpers.test',
            'password' => 'wrong',
        ])->assertStatus(429);
    }
}
