<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProgramRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'type' => 'required|in:online,offline,group,branch',
            'category' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'duration' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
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
            'name.required' => 'Program name is required.',
            'type.required' => 'Program type is required.',
            'type.in' => 'Invalid program type selected.',
            'price.required' => 'Program price is required.',
            'price.numeric' => 'Program price must be a number.',
            'price.min' => 'Program price cannot be negative.',
            'commission_rate.numeric' => 'Commission rate must be a number.',
            'commission_rate.max' => 'Commission rate cannot exceed 100%.',
        ];
    }
}