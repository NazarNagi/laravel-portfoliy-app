<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCertificationRequest extends FormRequest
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
            'issuing_organization' => 'required|string|max:150',
            'issue_date' => 'required|date',
            'expiration_date' => 'nullable|date|after:issue_date',
            'cert_url' => 'nullable|url|max:512',
            'certification_status' => 'nullable|boolean',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
        ];
    }
}
