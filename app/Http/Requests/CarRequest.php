<?php

namespace App\Http\Requests;

use App\Models\Car;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /** Clean the input before validating: "vbn 4521 " becomes "VBN 4521" */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'plate_number' => strtoupper(trim((string) $this->plate_number)),
        ]);
    }

    public function rules(): array
    {
        // On update, ignore the car's own plate number in the unique check
        $carId = $this->route('car')?->id;

        return [
            'brand' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:50'],
            'plate_number' => ['required', 'string', 'max:15', Rule::unique('cars', 'plate_number')->ignore($carId)],
            'type' => ['required', Rule::in(Car::TYPES)],
            'seats' => ['required', 'integer', 'min:2', 'max:15'],
            'transmission' => ['required', Rule::in(Car::TRANSMISSIONS)],
            'daily_rate' => ['required', 'numeric', 'gt:0', 'max:10000'],
            'status' => ['required', Rule::in(Car::STATUSES)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'daily_rate.gt' => 'The daily rate must be greater than 0.',
            'image.max' => 'The car photo must not be larger than 2 MB.',
        ];
    }
}