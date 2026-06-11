<?php

namespace App\Enums;

enum PomodoroSessionType: string
{
    case Focus = 'focus';
    case ShortBreak = 'short_break';
    case LongBreak = 'long_break';
}
