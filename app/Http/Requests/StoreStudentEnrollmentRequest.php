<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentEnrollmentRequest extends FormRequest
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
            'student_name' => 'required|string|max:255',
            'student_email' => 'required|email|max:255',
            'student_phone' => 'required|string|max:20',
            'student_address' => 'nullable|string',
            'program_id' => 'required|exists:programs,id',
            'referral_code' => 'nullable|string|exists:referral_codes,code',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'student_name.required' => 'Student name is required.',
            'student_email.required' => 'Student email is required.',
            'student_email.email' => 'Please provide a valid email address.',
            'student_phone.required' => 'Student phone number is required.',
            'program_id.required' => 'Please select a program.',
            'program_id.exists' => 'Selected program does not exist.',
            'referral_code.exists' => 'Invalid referral code.',
        ];
    }
}