<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PomodoroSettingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'focus_minutes' => $this->focus_minutes,
            'short_break_minutes' => $this->short_break_minutes,
            'long_break_minutes' => $this->long_break_minutes,
            'sessions_before_long_break' => $this->sessions_before_long_break,
            'auto_start_breaks' => $this->auto_start_breaks,
            'auto_start_focus' => $this->auto_start_focus,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
