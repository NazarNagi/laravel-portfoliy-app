<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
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
        
        // Auto-generate slug if empty
        if (empty($input['slug']) && !empty($input['title'])) {
            $input['slug'] = \Illuminate\Support\Str::slug($input['title']);
        }
        
        $this->replace($input);
    }

    public function rules(): array
    {
        return [
            'blog_id' => 'required|exists:blogs,id',
            'title' => 'required|string|max:150',
            'slug' => 'nullable|string|max:255|unique:posts,slug',
            'content' => 'required|string',
            'publish_state' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'post_status' => 'nullable|boolean',
            'featured_media' => 'nullable|image|max:5120',
            'inline_images.*' => 'nullable|image|max:5120',
            'mentioned_projects' => 'nullable|array',
            'mentioned_projects.*' => 'exists:projects,id',
        ];
    }
}
