<?php

namespace App\Services;

use App\Enums\PomodoroSessionType;
use App\Models\PomodoroSetting;
use App\Models\User;

class PomodoroService
{
    public function settingsFor(User $user): PomodoroSetting
    {
        return PomodoroSetting::query()->firstOrCreate(
            ['user_id' => $user->id],
            PomodoroSetting::defaultsFor($user),
        );
    }

    public function plannedDurationSeconds(PomodoroSetting $settings, PomodoroSessionType $type, ?int $override = null): int
    {
        if ($override !== null) {
            return $override;
        }

        $minutes = match ($type) {
            PomodoroSessionType::Focus => $settings->focus_minutes,
            PomodoroSessionType::ShortBreak => $settings->short_break_minutes,
            PomodoroSessionType::LongBreak => $settings->long_break_minutes,
        };

        return $minutes * 60;
    }
}
