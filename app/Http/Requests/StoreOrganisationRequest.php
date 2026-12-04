<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrganisationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // role:nep_admin already enforced at route level
    }

    protected function prepareForValidation(): void
    {
        $this->merge(array_filter([
            'contact_name' => $this->input('contact_name') ?? $this->input('contactName'),
            'member_since' => $this->input('member_since') ?? $this->input('memberSince'),
        ], fn($v) => $v !== null));
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:organisations,email'],
            'website' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'member_since' => ['nullable', 'integer', 'min:1900', 'max:' . (int) date('Y') + 1],
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
            'logo' => ['sometimes', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'website.url' => 'Enter a valid website address starting with http:// or https://',
            'short_description.max' => 'Short description may not be longer than 500 characters.',
        ];
    }
}
