<?php

namespace App\Http\Requests;

use App\Models\Screening;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** The seat picker sends "12,13,14" — turn it into an array before validating. */
    protected function prepareForValidation(): void
    {
        $raw = $this->input('seat_ids', '');

        $this->merge([
            'seat_ids' => is_array($raw)
                ? $raw
                : array_values(array_filter(array_map('intval', explode(',', (string) $raw)))),
        ]);
    }

    public function rules(): array
    {
        $guest = $this->user() === null;

        return [
            'seat_ids' => ['required', 'array', 'min:1', 'max:'.Screening::MAX_SEATS_PER_BOOKING],
            'seat_ids.*' => ['integer', 'distinct'],
            'name' => ['required', 'string', 'max:100'],
            'booking_type' => [Rule::requiredIf($guest), 'nullable', Rule::in(['guest', 'register'])],
            'email' => [Rule::requiredIf($guest), 'nullable', 'email', 'max:255',
                Rule::when($this->input('booking_type') === 'register', [Rule::unique('users', 'email')])],
            'password' => [Rule::requiredIf($guest && $this->input('booking_type') === 'register'), 'nullable', 'string', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'seat_ids.required' => 'Please select at least one seat.',
            'seat_ids.max' => 'You can book at most '.Screening::MAX_SEATS_PER_BOOKING.' seats at once.',
            'email.unique' => 'An account with this e-mail already exists — please log in first.',
        ];
    }
}
