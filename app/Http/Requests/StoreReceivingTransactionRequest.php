<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReceivingTransactionRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'batch_number' => ['nullable', 'string', 'max:255'],
            'fund_number' => ['required', 'string', 'max:255'],
            'release_id' => ['required', 'integer', 'exists:releases,id'],
            'release_type_id' => [
                'nullable',
                'integer',
                Rule::exists('release_types', 'id')->where('release_id', $this->integer('release_id')),
            ],
            'bank_id' => ['required', 'exists:banks,id'],
            'total_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'transaction_date' => ['required', 'date'],
            'saro_number' => ['required', 'string', 'max:255'],
            'saro_date' => ['required', 'date'],
            'nca_number' => ['required', 'string', 'max:255'],
            'nca_date' => ['required', 'date'],
        ];
    }
}
