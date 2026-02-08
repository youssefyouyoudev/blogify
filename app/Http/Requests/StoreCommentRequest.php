<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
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
            'body' => ['required', 'string', 'min:3', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'Comment text is required.',
            'body.min' => 'Comment must be at least 3 characters.',
            'body.max' => 'Comment may not be greater than 2000 characters.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('body')) {
            $this->merge([
                'body' => strip_tags(trim((string) $this->input('body'))),
            ]);
        }
    }
}
