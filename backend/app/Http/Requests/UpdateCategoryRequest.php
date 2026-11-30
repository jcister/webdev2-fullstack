<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category')?->id;

        return [
            'name' => [
                'sometimes',
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('categories', 'name')->ignore($categoryId),
            ],
            'description' => ['sometimes', 'required', 'string', 'min:3', 'max:255'],
            'type' => ['sometimes', 'required', Rule::in(['income', 'expense'])],
            'color' => ['sometimes', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Another category already uses this name.',
            'type.in' => 'Category type must be either income or expense.',
            'color.regex' => 'Color must be a valid 6-digit hex code (e.g. #1769aa).',
        ];
    }
}
