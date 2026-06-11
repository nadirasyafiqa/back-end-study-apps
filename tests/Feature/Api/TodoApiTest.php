<?php

namespace Tests\Feature\Api;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_manage_todos(): void
    {
        $user = $this->actingAsApiUser();

        $create = $this->apiPost('/todos', [
            'title' => 'Read chapter 5',
            'priority' => 'high',
            'due_at' => now()->addDay()->toIso8601String(),
        ], $user);

        $this->assertApiSuccess($create, 201)
            ->assertJsonPath('data.todo.title', 'Read chapter 5')
            ->assertJsonPath('data.todo.is_completed', false);

        $todoId = $create->json('data.todo.id');

        $this->apiGet('/todos?priority=high', $user)
            ->assertJsonPath('data.meta.total', 1);

        $this->apiPatch("/todos/{$todoId}/toggle", [], $user)
            ->assertJsonPath('data.todo.is_completed', true);

        $this->apiPut("/todos/{$todoId}", ['title' => 'Read chapter 5 & 6'], $user)
            ->assertJsonPath('data.todo.title', 'Read chapter 5 & 6');

        $this->apiDelete("/todos/{$todoId}", $user)
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('todos', ['id' => $todoId]);
    }

    public function test_user_cannot_access_another_users_todo(): void
    {
        $owner = $this->actingAsApiUser();
        $other = $this->actingAsApiUser();

        $todo = Todo::query()->create([
            'user_id' => $owner->id,
            'title' => 'Private task',
            'is_completed' => false,
            'priority' => 'medium',
        ]);

        $this->apiGet("/todos/{$todo->id}", $other)->assertStatus(404);
    }
}
