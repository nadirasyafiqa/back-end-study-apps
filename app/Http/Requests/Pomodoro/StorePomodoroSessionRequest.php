<?php

namespace App\Http\Requests\Pomodoro;

use App\Enums\PomodoroSessionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePomodoroSessionRequest extends FormRequest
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
            'session_type' => ['required', Rule::enum(PomodoroSessionType::class)],
            'todo_id' => ['nullable', 'integer', 'exists:todos,id'],
            'notes' => ['nullable', 'string', 'max:255'],
            'planned_duration_seconds' => ['nullable', 'integer', 'min:60', 'max:7200'],
            'completed' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('type') && ! $this->has('session_type')) {
            $this->merge([
                'session_type' => $this->input('type'),
            ]);
        }

        if ($this->has('duration_seconds') && ! $this->has('planned_duration_seconds')) {
            $this->merge([
                'planned_duration_seconds' => (int) $this->input('duration_seconds'),
            ]);
        }
    }
}
