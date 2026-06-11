<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'current_streak_days',
    'longest_streak_days',
    'last_activity_date',
])]
class UserStreak extends Model
{
    public $incrementing = false;

    protected $primaryKey = 'user_id';

    protected function casts(): array
    {
        return [
            'current_streak_days' => 'integer',
            'longest_streak_days' => 'integer',
            'last_activity_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function defaultsFor(User $user): array
    {
        return [
            'user_id' => $user->id,
            'current_streak_days' => 0,
            'longest_streak_days' => 0,
            'last_activity_date' => null,
        ];
    }
}
