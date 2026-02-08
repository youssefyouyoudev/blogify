<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $postId = $this->route('post')?->id;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('posts', 'slug')->ignore($postId)],
            'image_url' => ['nullable', 'url', 'active_url', 'max:1024', 'not_regex:/\.svg($|\?)/i'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Title is required.',
            'slug.required' => 'Slug is required.',
            'slug.unique' => 'Slug must be unique.',
            'image_url.url' => 'Image URL must be a valid URL.',
            'image_url.active_url' => 'Image URL must point to an active host.',
            'image_url.not_regex' => 'SVG images are not allowed.',
            'category_id.required' => 'Category is required.',
            'category_id.exists' => 'Selected category is invalid.',
            'body.required' => 'Body content is required.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => $this->filled('title') ? trim((string) $this->input('title')) : null,
            'slug' => $this->filled('slug') ? trim((string) $this->input('slug')) : null,
            'image_url' => $this->filled('image_url') ? trim((string) $this->input('image_url')) : null,
            'excerpt' => $this->filled('excerpt') ? trim((string) $this->input('excerpt')) : null,
        ]);
    }
}
