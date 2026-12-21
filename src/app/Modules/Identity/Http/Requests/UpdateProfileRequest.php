<?php

namespace App\Modules\Identity\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'display_name' => ['nullable', 'string', 'max:50'],
            'accessibility_preferences' => ['nullable', 'array:high_contrast,font_size,reduce_motion'],
            'accessibility_preferences.high_contrast' => ['sometimes', 'boolean'],
            'accessibility_preferences.font_size' => ['sometimes', 'string', 'in:normal,large,extra_large'],
            'accessibility_preferences.reduce_motion' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'display_name.max' => __('profile.validation.display_name_max'),
            'accessibility_preferences.array' => __('profile.validation.preferences_array'),
            'accessibility_preferences.high_contrast.boolean' => __('profile.validation.high_contrast_boolean'),
            'accessibility_preferences.font_size.in' => __('profile.validation.font_size_in'),
            'accessibility_preferences.reduce_motion.boolean' => __('profile.validation.reduce_motion_boolean'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'display_name' => __('profile.fields.display_name'),
            'accessibility_preferences.font_size' => __('profile.fields.font_size'),
        ];
    }
}
