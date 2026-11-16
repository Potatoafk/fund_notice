<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFundAllocationRequest;
use App\Models\Bank;
use App\Models\Barangay;
use App\Models\FundTransaction;
use App\Models\Municipality;
use App\Models\Nca;
use App\Models\Province;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class FundAllocationController extends Controller
{
    public function create(FundTransaction $fundTransaction): Response
    {
        abort_unless($fundTransaction->releaseType()->where('code', 'like', 'LGSF-%')->exists(), 404);

        return Inertia::render('user/transactions/process', [
            'transaction' => $fundTransaction->load('releaseType:id,code,name'),
            'provinces' => Province::query()->orderBy('name')->get(['id', 'name']),
            'municipalities' => Municipality::query()->orderBy('name')->get(['id', 'province_id', 'name']),
            'barangays' => Barangay::query()->orderBy('name')->get(['id', 'municipality_id', 'name']),
            'banks' => Bank::query()->orderBy('name')->get(['id', 'name']),
            'allocations' => $fundTransaction->allocations()
                ->with(['province:id,name', 'municipality:id,name', 'barangay:id,name', 'bank:id,name', 'nca:id,nca_number', 'projects'])
                ->get(),
        ]);
    }

    public function store(
        StoreFundAllocationRequest $request,
        FundTransaction $fundTransaction,
    ): RedirectResponse {
        abort_unless($fundTransaction->releaseType()->where('code', 'like', 'LGSF-%')->exists(), 404);

        $validated = $request->validated();
        $this->validateAllocationStructure($validated, $fundTransaction);

        DB::transaction(function () use ($validated, $fundTransaction): void {
            $fundTransaction->allocations()->delete();

            foreach ($validated['allocations'] as $allocationData) {
                $nca = Nca::query()->firstOrCreate([
                    'bank_id' => $allocationData['bank_id'],
                    'batch' => $fundTransaction->batch,
                    'nca_number' => $allocationData['nca_number'],
                ]);
                $allocationAmountCents = collect($allocationData['projects'])
                    ->sum(fn (array $project): int => $this->toCents((string) $project['amount']));
                $allocation = $fundTransaction->allocations()->create([
                    'allocation_level' => $allocationData['allocation_level'],
                    'saro' => $fundTransaction->saro,
                    'bank_id' => $allocationData['bank_id'],
                    'nca_id' => $nca->id,
                    'province_id' => $allocationData['allocation_level'] === 'province' ? $allocationData['province_id'] : null,
                    'municipality_id' => $allocationData['allocation_level'] === 'municipality' ? $allocationData['municipality_id'] : null,
                    'barangay_id' => $allocationData['allocation_level'] === 'barangay' ? $allocationData['barangay_id'] : null,
                    'amount' => $this->centsToAmount($allocationAmountCents),
                ]);
                $allocation->projects()->createMany($allocationData['projects']);
            }

            $fundTransaction->update(['status' => 'allocated']);
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Fund allocation saved.']);

        return to_route('user.transactions');
    }

    /**
     * @param  array{allocations: array<int, array<string, mixed>>}  $validated
     */
    private function validateAllocationStructure(array $validated, FundTransaction $fundTransaction): void
    {
        $placeKeys = collect($validated['allocations'])->map(function (array $allocation): string {
            $level = $allocation['allocation_level'];
            $placeId = $allocation[$level.'_id'] ?? null;

            abort_if($placeId === null, 422, 'Each allocation must have a place selected.');

            return $level.':'.$placeId;
        });

        abort_if(
            $placeKeys->duplicates()->isNotEmpty(),
            422,
            'Each place can only be selected once for this transaction.',
        );

        $this->validatePlaceRelationships($validated['allocations']);

        $totalCents = collect($validated['allocations'])
            ->flatMap(fn (array $allocation): array => $allocation['projects'])
            ->sum(fn (array $project): int => $this->toCents((string) $project['amount']));

        abort_unless($totalCents === $this->toCents((string) $fundTransaction->amount), 422, 'Project allocations must equal the transaction amount.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $allocations
     */
    private function validatePlaceRelationships(array $allocations): void
    {
        foreach ($allocations as $allocation) {
            $level = $allocation['allocation_level'];
            $placeId = $allocation[$level.'_id'] ?? null;

            abort_if(
                collect(['province', 'municipality', 'barangay'])
                    ->reject(fn (string $candidate): bool => $candidate === $level)
                    ->contains(fn (string $candidate): bool => filled($allocation[$candidate.'_id'] ?? null)),
                422,
                'Only the selected allocation level may have a place selected.',
            );

            if ($level === 'municipality') {
                abort_unless(
                    Municipality::query()->whereKey($placeId)->exists(),
                    422,
                    'The selected municipality is invalid.',
                );
            }

            if ($level === 'barangay') {
                abort_unless(
                    Barangay::query()->whereKey($placeId)->exists(),
                    422,
                    'The selected barangay is invalid.',
                );
            }
        }
    }

    private function toCents(string $amount): int
    {
        [$whole, $decimal] = array_pad(explode('.', $amount, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad(substr($decimal, 0, 2), 2, '0');
    }

    private function centsToAmount(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }
}
