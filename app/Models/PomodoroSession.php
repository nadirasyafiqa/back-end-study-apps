<?php

namespace App\Models;

use App\Enums\PomodoroSessionStatus;
use App\Enums\PomodoroSessionType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'todo_id',
    'session_type',
    'planned_duration_seconds',
    'actual_duration_seconds',
    'status',
    'notes',
    'started_at',
    'ended_at',
])]
class PomodoroSession extends Model
{
    protected function casts(): array
    {
        return [
            'session_type' => PomodoroSessionType::class,
            'status' => PomodoroSessionStatus::class,
            'planned_duration_seconds' => 'integer',
            'actual_duration_seconds' => 'integer',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function todo(): BelongsTo
    {
        return $this->belongsTo(Todo::class);
    }

    public function scopeForUser(Builder $query, User|int $user): Builder
    {
        $userId = $user instanceof User ? $user->id : $user;

        return $query->where('user_id', $userId);
    }

    public function scopeInProgress(Builder $query): Builder
    {
        return $query->where('status', PomodoroSessionStatus::InProgress);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', PomodoroSessionStatus::Completed);
    }
}
