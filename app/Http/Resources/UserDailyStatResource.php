<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserDailyStatResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'activity_date' => $this->activity_date->toDateString(),
            'focus_seconds' => $this->focus_seconds,
            'focus_minutes' => (int) round($this->focus_seconds / 60),
            'pomodoro_sessions_completed' => $this->pomodoro_sessions_completed,
            'todos_completed' => $this->todos_completed,
            'flashcards_reviewed' => $this->flashcards_reviewed,
        ];
    }
}
