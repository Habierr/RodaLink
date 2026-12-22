<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only the customer who made the booking can upload its receipt
        return $this->route('booking')->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'reference' => ['required', 'string', 'max:50'],
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'reference.required' => 'Please enter the transaction reference from your bank.',
            'receipt.required' => 'Please choose your receipt file.',
            'receipt.mimes' => 'The receipt must be a file of type: jpg, png, pdf.',
            'receipt.max' => 'The receipt must not be larger than 2 MB.',
        ];
    }
}