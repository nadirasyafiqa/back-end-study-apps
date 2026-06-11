<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PomodoroSessionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'todo_id' => $this->todo_id,
            'session_type' => $this->session_type?->value,
            'type' => $this->session_type?->value,
            'planned_duration_seconds' => $this->planned_duration_seconds,
            'actual_duration_seconds' => $this->actual_duration_seconds,
            'duration_seconds' => $this->actual_duration_seconds ?? $this->planned_duration_seconds,
            'status' => $this->status?->value,
            'notes' => $this->notes,
            'started_at' => $this->started_at?->toIso8601String(),
            'ended_at' => $this->ended_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
