<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->apiPost('/auth/register', [
            'name' => 'Demo Student',
            'email' => 'student@studyhelpers.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertApiSuccess($response, 201)
            ->assertJsonPath('data.user.email', 'student@studyhelpers.test')
            ->assertJsonStructure(['data' => ['token', 'token_type', 'user']]);

        $this->assertDatabaseHas('users', ['email' => 'student@studyhelpers.test']);
        $this->assertDatabaseHas('pomodoro_settings', ['user_id' => 1]);
        $this->assertDatabaseHas('user_streaks', ['user_id' => 1]);
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = $this->createApiUser(['email' => 'login@studyhelpers.test']);

        $login = $this->apiPost('/auth/login', [
            'email' => 'login@studyhelpers.test',
            'password' => 'password',
        ]);

        $this->assertApiSuccess($login)
            ->assertJsonStructure(['data' => ['token']]);

        $token = $login->json('data.token');

        $me = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson($this->apiUri('/auth/me'));

        $this->assertApiSuccess($me)
            ->assertJsonPath('data.user.id', $user->id);

        $logout = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson($this->apiUri('/auth/logout'));

        $this->assertApiSuccess($logout);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $this->createApiUser(['email' => 'wrong@studyhelpers.test']);

        $response = $this->apiPost('/auth/login', [
            'email' => 'wrong@studyhelpers.test',
            'password' => 'bad-password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_protected_routes_require_authentication(): void
    {
        $this->getJson($this->apiUri('/todos'))->assertStatus(401);
    }
}
