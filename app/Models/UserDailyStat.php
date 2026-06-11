<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'activity_date',
    'focus_seconds',
    'pomodoro_sessions_completed',
    'todos_completed',
])]
class UserDailyStat extends Model
{
    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'focus_seconds' => 'integer',
            'pomodoro_sessions_completed' => 'integer',
            'todos_completed' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser(Builder $query, User|int $user): Builder
    {
        $userId = $user instanceof User ? $user->id : $user;

        return $query->where('user_id', $userId);
    }

    public function scopeBetweenDates(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('activity_date', [$from, $to]);
    }
}
