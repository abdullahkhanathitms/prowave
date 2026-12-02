<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:180'],
            'phone' => ['required', 'string', 'min:7', 'max:50'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'required_service' => ['required', 'string', 'max:160'],
            'budget' => ['nullable', 'string', 'max:100'],
            'project_description' => ['required', 'string', 'min:15', 'max:4000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Please enter your full name.',
            'email.required' => 'Please provide a valid email address.',
            'email.email' => 'Please enter a properly formatted email address.',
            'phone.required' => 'Please provide a contact phone number.',
            'required_service.required' => 'Please select the service you need.',
            'project_description.required' => 'Please describe your project requirements.',
            'project_description.min' => 'Please provide at least 15 characters describing your project.',
        ];
    }
}
