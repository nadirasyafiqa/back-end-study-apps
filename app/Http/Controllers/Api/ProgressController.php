<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\UserDailyStatResource;
use App\Http\Resources\UserStreakResource;
use App\Models\UserDailyStat;
use App\Models\UserStreak;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function streak(Request $request): JsonResponse
    {
        $streak = UserStreak::query()->firstOrCreate(
            ['user_id' => $this->user($request)->id],
            UserStreak::defaultsFor($this->user($request)),
        );

        return $this->success([
            'streak' => new UserStreakResource($streak),
        ]);
    }

    public function dailyStats(Request $request): JsonResponse
    {
        $from = $request->query('from', Carbon::today()->subDays(6)->toDateString());
        $to = $request->query('to', Carbon::today()->toDateString());

        $stats = UserDailyStat::query()
            ->forUser($this->user($request))
            ->betweenDates($from, $to)
            ->orderBy('activity_date')
            ->get();

        return $this->success([
            'daily_stats' => UserDailyStatResource::collection($stats),
            'range' => ['from' => $from, 'to' => $to],
        ]);
    }

    public function summary(Request $request): JsonResponse
    {
        $user = $this->user($request);
        $days = $request->integer('days', 7);
        $from = Carbon::today()->subDays($days - 1)->toDateString();
        $to = Carbon::today()->toDateString();

        $stats = UserDailyStat::query()
            ->forUser($user)
            ->betweenDates($from, $to)
            ->get();

        $streak = UserStreak::query()->firstOrCreate(
            ['user_id' => $user->id],
            UserStreak::defaultsFor($user),
        );

        return $this->success([
            'streak' => new UserStreakResource($streak),
            'totals' => [
                'focus_seconds' => $stats->sum('focus_seconds'),
                'focus_minutes' => (int) round($stats->sum('focus_seconds') / 60),
                'pomodoro_sessions_completed' => $stats->sum('pomodoro_sessions_completed'),
                'todos_completed' => $stats->sum('todos_completed'),
                'flashcards_reviewed' => $stats->sum('flashcards_reviewed'),
            ],
            'daily_stats' => UserDailyStatResource::collection($stats),
            'range' => ['from' => $from, 'to' => $to, 'days' => $days],
        ]);
    }

    'recent_activity' => \App\Models\UserDailyStat::query()
    ->forUser($user)
    ->orderByDesc('activity_date')
    ->limit(6)
    ->get()
    ->map(fn($s) => [
        'id'         => $s->id,
        'title'      => "{$s->todos_completed} todos · {$s->pomodoro_sessions_completed} pomodoro sessions",
        'type'       => 'daily_summary',
        'created_at' => $s->activity_date,
    ]),
}
