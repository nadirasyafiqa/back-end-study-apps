<?php

namespace App\Http\Requests\Pomodoro;

use Illuminate\Foundation\Http\FormRequest;

class CompletePomodoroSessionRequest extends FormRequest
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
            'actual_duration_seconds' => ['nullable', 'integer', 'min:1', 'max:7200'],
        ];
    }
}
