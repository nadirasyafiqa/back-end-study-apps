<?php

namespace App\Services;

use App\Models\PomodoroSetting;
use App\Models\User;
use App\Models\UserStreak;

class UserSetupService
{
    public function initialize(User $user): void
    {
        PomodoroSetting::query()->create(PomodoroSetting::defaultsFor($user));
        UserStreak::query()->create(UserStreak::defaultsFor($user));
    }
}
