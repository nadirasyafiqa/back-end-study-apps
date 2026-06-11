<?php

namespace App\Http\Requests\Pomodoro;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePomodoroSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'focus_minutes' => ['sometimes', 'integer', 'min:1', 'max:180'],
            'short_break_minutes' => ['sometimes', 'integer', 'min:1', 'max:60'],
            'long_break_minutes' => ['sometimes', 'integer', 'min:1', 'max:120'],
            'sessions_before_long_break' => ['sometimes', 'integer', 'min:1', 'max:20'],
            'auto_start_breaks' => ['sometimes', 'boolean'],
            'auto_start_focus' => ['sometimes', 'boolean'],
        ];
    }
}
