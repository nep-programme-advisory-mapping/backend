<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrganisationProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // The organisation name can only be changed by an NEP Admin
            // (PUT /admin/organisations/{id}, permission organisations.update).
            'name' => ['prohibited'],
            'contact_name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255'],
            'website' => ['sometimes', 'nullable', 'string', 'max:255', 'url:http,https'],
            'short_description' => ['sometimes', 'nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.prohibited' => 'The organisation name can only be changed by an NEP Admin.',
            'website.url' => 'Enter a valid website address starting with http:// or https://',
            'short_description.max' => 'Short description may not be longer than 500 characters.',
        ];
    }
}
