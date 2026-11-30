<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100', 'unique:categories,name'],
            'description' => ['required', 'string', 'min:3', 'max:255'],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'color' => ['sometimes', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a category name.',
            'name.unique' => 'A category with this name already exists.',
            'description.required' => 'Please provide a short description for this category.',
            'type.in' => 'Category type must be either income or expense.',
            'color.regex' => 'Color must be a valid 6-digit hex code (e.g. #1769aa).',
        ];
    }
}
