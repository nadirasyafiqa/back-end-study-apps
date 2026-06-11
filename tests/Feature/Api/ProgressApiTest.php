<?php

namespace Tests\Feature\Api;

use App\Models\UserDailyStat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgressApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_progress(): void
    {
        $user = $this->actingAsApiUser();

        UserDailyStat::query()->create([
            'user_id' => $user->id,
            'activity_date' => now()->toDateString(),
            'focus_seconds' => 3600,
            'pomodoro_sessions_completed' => 2,
            'todos_completed' => 3,
        ]);

        $this->apiGet('/progress/streak', $user)
            ->assertJsonStructure(['data' => ['streak' => ['current_streak_days']]]);

        $this->apiGet('/progress/daily-stats', $user)
            ->assertJsonPath('data.daily_stats.0.focus_seconds', 3600);

        $this->apiGet('/progress/summary?days=7', $user)
            ->assertJsonPath('data.totals.focus_minutes', 60)
            ->assertJsonPath('data.totals.todos_completed', 3);
    }
}
