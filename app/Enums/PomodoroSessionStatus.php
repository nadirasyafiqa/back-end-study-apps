<?php

namespace App\Enums;

enum PomodoroSessionStatus: string
{
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
