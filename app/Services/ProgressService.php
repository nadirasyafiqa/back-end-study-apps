<?php

namespace App\Services;

use App\Models\PomodoroSession;
use App\Models\User;
use App\Models\UserDailyStat;
use App\Models\UserStreak;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProgressService
{
    public function recordActivity(User $user): void
    {
        $this->touchActivity($user);
    }

    public function recordTodoCompleted(User $user): void
    {
        $this->touchActivity($user, function (UserDailyStat $stat) {
            $stat->increment('todos_completed');
        });
    }

    public function recordPomodoroCompleted(User $user, PomodoroSession $session): void
    {
        $seconds = $session->actual_duration_seconds ?? $session->planned_duration_seconds;

        $this->touchActivity($user, function (UserDailyStat $stat) use ($seconds) {
            $stat->increment('pomodoro_sessions_completed');
            $stat->increment('focus_seconds', $seconds);
        });
    }

    public function recordFlashcardReviewed(User $user, int $count = 1): void
    {
        $this->touchActivity($user, function (UserDailyStat $stat) use ($count) {
            $stat->increment('flashcards_reviewed', $count);
        });
    }

    private function touchActivity(User $user, ?callable $updateStat = null): void
    {
        DB::transaction(function () use ($user, $updateStat) {
            $today = Carbon::today();

            $stat = UserDailyStat::query()->firstOrCreate(
                ['user_id' => $user->id, 'activity_date' => $today],
                [
                    'focus_seconds' => 0,
                    'pomodoro_sessions_completed' => 0,
                    'todos_completed' => 0,
                    'flashcards_reviewed' => 0,
                ],
            );

            if ($updateStat) {
                $updateStat($stat);
            }

            $this->updateStreak($user, $today);
        });
    }

    private function updateStreak(User $user, Carbon $today): void
    {
        $streak = UserStreak::query()->firstOrCreate(
            ['user_id' => $user->id],
            UserStreak::defaultsFor($user),
        );

        $lastActivity = $streak->last_activity_date;

        if ($lastActivity?->isSameDay($today)) {
            return;
        }

        if ($lastActivity && $lastActivity->copy()->addDay()->isSameDay($today)) {
            $streak->current_streak_days++;
        } else {
            $streak->current_streak_days = 1;
        }

        $streak->longest_streak_days = max(
            $streak->longest_streak_days,
            $streak->current_streak_days,
        );
        $streak->last_activity_date = $today;
        $streak->save();
    }
}
