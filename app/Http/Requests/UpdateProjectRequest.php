<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
        protected function prepareForValidation()
    {
        $input = $this->all();
        // Assuming we have a global helper or use PHP's strip_tags for basic sanitization
        foreach ($input as $key => $value) {
            if (is_string($value)) {
                $input[$key] = strip_tags($value, '<b><i><u><strong><em><a><p><br><ul><ol><li><h1><h2><h3><h4><h5><h6>');
            }
        }
        $this->replace($input);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'repository_url' => 'nullable|url|max:512',
            'live_url' => 'nullable|url|max:512',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'project_status' => 'nullable|boolean',
            'main_cover' => 'nullable|image|max:2048',
            'gallery_images.*' => 'nullable|image|max:2048',
        ];
    }
}
