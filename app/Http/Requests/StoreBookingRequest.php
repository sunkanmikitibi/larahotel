<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'checkIn' => 'required|date|after_or_equal:today',
            'checkOut' => 'required|date|after:checkIn',
            'guests' => 'required|integer|min:1|max:10',
            'selectedRoomId' => 'required|exists:rooms,id',
            'first_name' => 'required|string|min:2|max:50',
            'last_name' => 'required|string|min:2|max:50',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|min:10|max:20|regex:/^[+]?[0-9\s\-\(\)]+$/',
            'paymentMethod' => 'required|in:card,cash,bank_transfer',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'The phone number format is invalid.',
            'email.unique' => 'An account with this email already exists. Please login instead.',
            'selectedRoomId.exists' => 'The selected room is no longer available.',
            'checkIn.after_or_equal' => 'Check-in date must be today or in the future.',
            'checkOut.after' => 'Check-out date must be after check-in date.',
        ];
    }
}
