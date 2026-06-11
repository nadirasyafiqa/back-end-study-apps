<?php

namespace App\Http\Requests\Todo;

use App\Enums\TodoPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTodoRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_at' => ['nullable', 'date'],
            'priority' => ['nullable', Rule::enum(TodoPriority::class)],
            'is_completed' => ['sometimes', 'boolean'],
        ];
    }
}
