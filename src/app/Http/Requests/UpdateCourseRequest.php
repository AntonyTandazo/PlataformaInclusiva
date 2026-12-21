<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage-content') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'language_type' => ['required', Rule::in(['braille', 'sign_language', 'inclusive_communication'])],
            'variant' => ['nullable', 'string', 'max:255'],
            'level' => ['required', Rule::in(['beginner', 'intermediate', 'advanced'])],
            'is_published' => ['required', 'boolean'],
        ];
    }
}
