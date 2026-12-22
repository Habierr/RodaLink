<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

/** Shared rules for customer details, used by Register and Edit profile */
class CustomerProfileRules
{
    public static function rules(?int $ignoreUserId = null, bool $documentsRequired = true): array
    {
        $doc = [$documentsRequired ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'];

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($ignoreUserId)],
            'ic_number' => ['required', 'regex:/^\d{6}-\d{2}-\d{4}$/', Rule::unique('users', 'ic_number')->ignore($ignoreUserId)],
            'phone' => ['required', 'regex:/^01\d-?\d{7,8}$/'],
            'address' => ['required', 'string', 'max:500'],
            'emergency_contact_name' => ['required', 'string', 'max:100'],
            'emergency_contact_phone' => ['required', 'regex:/^01\d-?\d{7,8}$/', 'different:phone'],
            'ic_image' => $doc,
            'license_image' => $doc,
        ];
    }

    public static function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name as per IC.',
            'ic_number.regex' => 'IC number must follow the format 010203-14-5678.',
            'ic_number.unique' => 'This IC number is already registered.',
            'phone.regex' => 'Contact number must be a Malaysian mobile number, e.g. 012-3456789.',
            'emergency_contact_phone.regex' => 'Emergency contact number must be a Malaysian mobile number, e.g. 019-8765432.',
            'emergency_contact_phone.different' => 'Emergency contact number must be different from your own number.',
            'ic_image.required' => 'Please upload a photo of your IC.',
            'license_image.required' => 'Please upload a photo of your driving licence.',
            'ic_image.mimes' => 'The IC file must be jpg, png or pdf.',
            'license_image.mimes' => 'The licence file must be jpg, png or pdf.',
            'ic_image.max' => 'The IC file must not be larger than 2 MB.',
            'license_image.max' => 'The licence file must not be larger than 2 MB.',
        ];
    }
}