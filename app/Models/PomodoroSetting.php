<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'focus_minutes',
    'short_break_minutes',
    'long_break_minutes',
    'sessions_before_long_break',
    'auto_start_breaks',
    'auto_start_focus',
])]
class PomodoroSetting extends Model
{
    public $incrementing = false;

    protected $primaryKey = 'user_id';

    protected function casts(): array
    {
        return [
            'focus_minutes' => 'integer',
            'short_break_minutes' => 'integer',
            'long_break_minutes' => 'integer',
            'sessions_before_long_break' => 'integer',
            'auto_start_breaks' => 'boolean',
            'auto_start_focus' => 'boolean',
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
            'focus_minutes' => 25,
            'short_break_minutes' => 5,
            'long_break_minutes' => 15,
            'sessions_before_long_break' => 4,
            'auto_start_breaks' => false,
            'auto_start_focus' => false,
        ];
    }
}
