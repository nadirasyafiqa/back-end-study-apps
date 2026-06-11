<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserStreakResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'current_streak_days' => $this->current_streak_days,
            'longest_streak_days' => $this->longest_streak_days,
            'last_activity_date' => $this->last_activity_date?->toDateString(),
        ];
    }
}
