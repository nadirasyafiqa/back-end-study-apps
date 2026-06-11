<?php

namespace Tests\Concerns;

use App\Models\User;
use App\Services\UserSetupService;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\Sanctum;

trait InteractsWithApi
{
    protected function createApiUser(array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        app(UserSetupService::class)->initialize($user);

        return $user;
    }

    protected function actingAsApiUser(?User $user = null): User
    {
        $user ??= $this->createApiUser();
        Sanctum::actingAs($user);

        return $user;
    }

    protected function apiGet(string $uri, ?User $user = null): TestResponse
    {
        if ($user) {
            Sanctum::actingAs($user);
        }

        return $this->getJson($this->apiUri($uri));
    }

    protected function apiPost(string $uri, array $data = [], ?User $user = null): TestResponse
    {
        if ($user) {
            Sanctum::actingAs($user);
        }

        return $this->postJson($this->apiUri($uri), $data);
    }

    protected function apiPut(string $uri, array $data = [], ?User $user = null): TestResponse
    {
        if ($user) {
            Sanctum::actingAs($user);
        }

        return $this->putJson($this->apiUri($uri), $data);
    }

    protected function apiPatch(string $uri, array $data = [], ?User $user = null): TestResponse
    {
        if ($user) {
            Sanctum::actingAs($user);
        }

        return $this->patchJson($this->apiUri($uri), $data);
    }

    protected function apiDelete(string $uri, ?User $user = null): TestResponse
    {
        if ($user) {
            Sanctum::actingAs($user);
        }

        return $this->deleteJson($this->apiUri($uri));
    }

    protected function apiUri(string $uri): string
    {
        return '/api/v1'.(str_starts_with($uri, '/') ? $uri : '/'.$uri);
    }

    protected function assertApiSuccess(TestResponse $response, int $status = 200): TestResponse
    {
        $response->assertStatus($status)
            ->assertJsonPath('success', true);

        return $response;
    }
}
