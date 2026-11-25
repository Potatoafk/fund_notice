<?php

namespace App\Http\Requests;

use App\Models\Barangay;
use App\Models\Municipality;
use App\Models\ReceivingTransaction;
use App\Support\Amount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreFundAllocationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var ReceivingTransaction $transaction */
        $transaction = $this->route('receivingTransaction');
        abort_unless($transaction->requiresAllocation(), 404);

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        /** @var ReceivingTransaction $transaction */
        $transaction = $this->route('receivingTransaction');
        $amountRules = ['required', 'numeric', 'gt:0', 'regex:/^\d{1,13}(\.\d{1,2})?$/'];

        return [
            'places' => ['required', 'array', 'min:1'],
            'places.*.level' => ['required', Rule::in(['Province', 'Municipality', 'Barangay'])],
            'places.*.provinceId' => ['required', 'integer', Rule::exists('provinces', 'id')],
            'places.*.municipalityId' => ['nullable', 'required_if:places.*.level,Municipality,Barangay', 'integer', Rule::exists('municipalities', 'id')],
            'places.*.barangayId' => ['nullable', 'required_if:places.*.level,Barangay', 'integer', Rule::exists('barangays', 'id')],
            'places.*.branchId' => ['required', 'integer', Rule::exists('bank_branches', 'id')->where('bank_id', $transaction->bank_id)],
            'places.*.amount' => $amountRules,
            'places.*.projects' => ['required', 'array', 'min:1'],
            'places.*.projects.*.name' => ['required', 'string', 'max:255'],
            'places.*.projects.*.amount' => $amountRules,
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                foreach ($this->input('places') as $index => $place) {
                    if ($place['level'] !== 'Province' && ! Municipality::query()
                        ->whereKey($place['municipalityId'])
                        ->where('province_id', $place['provinceId'])
                        ->exists()) {
                        $validator->errors()->add("places.$index.municipalityId", 'The municipality must belong to the selected province.');
                    }

                    if ($place['level'] === 'Barangay' && ! Barangay::query()
                        ->whereKey($place['barangayId'])
                        ->where('municipality_id', $place['municipalityId'])
                        ->exists()) {
                        $validator->errors()->add("places.$index.barangayId", 'The barangay must belong to the selected municipality.');
                    }

                    $remaining = Amount::toCents((string) $place['amount']);
                    foreach ($place['projects'] as $project) {
                        $projectAmount = Amount::toCents((string) $project['amount']);
                        if ($projectAmount > $remaining) {
                            $validator->errors()->add("places.$index.projects", 'Project amounts cannot exceed the place amount.');
                            break;
                        }
                        $remaining -= $projectAmount;
                    }
                }
            },
        ];
    }
}
