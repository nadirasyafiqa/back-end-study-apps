<?php

namespace Tests\Feature\Api;

use App\Enums\PomodoroSessionStatus;
use App\Models\PomodoroSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PomodoroApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_manage_pomodoro_settings_and_sessions(): void
    {
        $user = $this->actingAsApiUser();

        $this->apiGet('/pomodoro/settings', $user)
            ->assertJsonPath('data.settings.focus_minutes', 25);

        $this->apiPut('/pomodoro/settings', ['focus_minutes' => 30], $user)
            ->assertJsonPath('data.settings.focus_minutes', 30);

        $start = $this->apiPost('/pomodoro/sessions', [
            'session_type' => 'focus',
        ], $user);

        $this->assertApiSuccess($start, 201)
            ->assertJsonPath('data.session.status', 'in_progress');

        $sessionId = $start->json('data.session.id');

        $this->apiPost('/pomodoro/sessions', ['session_type' => 'short_break'], $user)
            ->assertStatus(422);

        $complete = $this->apiPost("/pomodoro/sessions/{$sessionId}/complete", [
            'actual_duration_seconds' => 1800,
        ], $user);

        $this->assertApiSuccess($complete)
            ->assertJsonPath('data.session.status', 'completed');

        $this->assertDatabaseHas('user_daily_stats', [
            'user_id' => $user->id,
            'focus_seconds' => 1800,
            'pomodoro_sessions_completed' => 1,
        ]);
    }

    public function test_user_can_cancel_pomodoro_session(): void
    {
        $user = $this->actingAsApiUser();

        $session = PomodoroSession::query()->create([
            'user_id' => $user->id,
            'session_type' => 'focus',
            'planned_duration_seconds' => 1500,
            'status' => PomodoroSessionStatus::InProgress,
            'started_at' => now(),
        ]);

        $this->apiPost("/pomodoro/sessions/{$session->id}/cancel", [], $user)
            ->assertJsonPath('data.session.status', 'cancelled');
    }

    public function test_user_can_create_completed_pomodoro_session_directly(): void
    {
        $user = $this->actingAsApiUser();

        $response = $this->apiPost('/pomodoro/sessions', [
            'type' => 'focus',
            'duration_seconds' => 1500,
            'completed' => true,
        ], $user);

        $this->assertApiSuccess($response, 201)
            ->assertJsonPath('data.session.status', 'completed')
            ->assertJsonPath('data.session.type', 'focus')
            ->assertJsonPath('data.session.duration_seconds', 1500);

        $this->assertDatabaseHas('user_daily_stats', [
            'user_id' => $user->id,
            'focus_seconds' => 1500,
            'pomodoro_sessions_completed' => 1,
        ]);
    }
}
