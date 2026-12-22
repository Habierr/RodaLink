<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'customer';
    }

    public function rules(): array
    {
        return [
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'payment_method' => ['required', Rule::in(['cash', 'online_transfer'])],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.after_or_equal' => 'The pick-up date cannot be in the past.',
            'end_date.after_or_equal' => 'The return date must be on or after the pick-up date.',
            'receipt.mimes' => 'The receipt must be a file of type: jpg, png, pdf.',
            'receipt.max' => 'The receipt must not be larger than 2 MB.',
        ];
    }

    /** Business rules that run after the basic rules pass */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if (! $this->user()->hasCompleteProfile()) {
                $validator->errors()->add('start_date', 'Please complete your profile (IC, licence and contact details) before booking.');
                return;
            }

            $car = $this->route('car');

            if ($car->status !== 'available') {
                $validator->errors()->add('start_date', 'This car is under maintenance and cannot be booked right now.');
                return;
            }

            // Date clash check
            if (! $car->isFreeBetween($this->start_date, $this->end_date)) {
                $validator->errors()->add('start_date', 'This car is not available for the selected dates. Please choose other dates.');
            }
        });
    }
}