<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFundAllocationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user('web') !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'allocations' => ['required', 'array', 'min:1'],
            'allocations.*.bank_id' => ['required', 'integer', Rule::exists('banks', 'id')],
            'allocations.*.nca_number' => ['required', 'string', 'max:100'],
            'allocations.*.allocation_level' => [
                'required',
                Rule::in(['province', 'municipality', 'barangay']),
            ],
            'allocations.*.province_id' => ['nullable', 'integer', Rule::exists('provinces', 'id')],
            'allocations.*.municipality_id' => ['nullable', 'integer', Rule::exists('municipalities', 'id')],
            'allocations.*.barangay_id' => ['nullable', 'integer', Rule::exists('barangays', 'id')],
            'allocations.*.projects' => ['required', 'array', 'min:1'],
            'allocations.*.projects.*.name' => ['required', 'string', 'max:255'],
            'allocations.*.projects.*.amount' => [
                'required',
                'numeric',
                'decimal:0,2',
                'regex:/^\d+(?:\.\d{1,2})?$/',
                'min:0.01',
            ],
        ];
    }
}
