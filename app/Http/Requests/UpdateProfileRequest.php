<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'active_url', 'max:255', 'starts_with:https://,http://'],
            'bio' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'website.url' => 'Website must be a valid URL.',
            'website.active_url' => 'Website must point to an active host.',
            'website.starts_with' => 'Website must start with http:// or https://.',
            'bio.max' => 'Bio may not be greater than 500 characters.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->filled('name') ? trim((string) $this->input('name')) : null,
            'website' => $this->filled('website') ? trim((string) $this->input('website')) : null,
            'bio' => $this->filled('bio') ? strip_tags(trim((string) $this->input('bio'))) : null,
        ]);
    }
}
