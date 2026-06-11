<?php

namespace App\Http\Requests\Todo;

use App\Enums\TodoPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTodoRequest extends FormRequest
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
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_at' => ['nullable', 'date'],
            'priority' => ['sometimes', Rule::enum(TodoPriority::class)],
            'is_completed' => ['sometimes', 'boolean'],
        ];
    }
}
