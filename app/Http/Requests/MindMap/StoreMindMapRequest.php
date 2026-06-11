<?php

namespace App\Http\Requests\MindMap;

use Illuminate\Foundation\Http\FormRequest;

class StoreMindMapRequest extends FormRequest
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
            'graph_data' => ['nullable', 'array'],
            'graph_data.nodes' => ['nullable', 'array'],
            'graph_data.edges' => ['nullable', 'array'],
            'viewport' => ['nullable', 'array'],
            'is_favorite' => ['sometimes', 'boolean'],
        ];
    }
}
