<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFundAllocationRequest;
use App\Http\Requests\StoreReceivingTransactionRequest;
use App\Models\AllottedPlace;
use App\Models\BankBranch;
use App\Models\Barangay;
use App\Models\FundAllocation;
use App\Models\FundNumber;
use App\Models\Municipality;
use App\Models\Province;
use App\Models\ReceivingTransaction;
use App\Support\Amount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ReceivingTransactionController extends Controller
{
    /**
     * Display a listing of all receiving transactions.
     */
    public function index(): Response
    {
        $transactions = ReceivingTransaction::query()
            ->with(['fundNumber', 'release', 'releaseType', 'bank'])
            ->latest()
            ->get()
            ->map(fn (ReceivingTransaction $t): array => [
                'id' => $t->id,
                'batch_number' => $t->batch_number,
                'fund_number' => $t->fundNumber->fund_number,
                'release_name' => $t->release->release_name,
                'release_type' => $t->releaseType?->release_type,
                'saro_number' => $t->saro_number,
                'nca_number' => $t->nca_number,
                'total_amount' => (float) $t->total_amount,
                'bank_name' => $t->bank->bank_name,
                'transaction_date' => $t->transaction_date?->format('Y-m-d'),
                'status' => $t->status,
                'created_at' => $t->created_at?->format('M d, Y'),
            ]);

        return Inertia::render('receiving-transactions/index', [
            'transactions' => $transactions,
        ]);
    }

    /**
     * Store a newly created receiving transaction in storage.
     */
    public function store(StoreReceivingTransactionRequest $request): RedirectResponse
    {
        $fundNumber = FundNumber::firstOrCreate([
            'fund_number' => trim($request->validated('fund_number')),
        ]);

        $transaction = ReceivingTransaction::create([
            'batch_number' => $request->validated('batch_number'),
            'fund_number_id' => $fundNumber->id,
            'release_id' => $request->validated('release_id'),
            'release_type_id' => $request->validated('release_type_id'),
            'saro_number' => $request->validated('saro_number'),
            'saro_date' => $request->validated('saro_date'),
            'nca_number' => $request->validated('nca_number'),
            'nca_date' => $request->validated('nca_date'),
            'total_amount' => $request->validated('total_amount'),
            'bank_id' => $request->validated('bank_id'),
            'transaction_date' => $request->validated('transaction_date'),
            'status' => 'Pending',
        ]);

        return redirect()->route('receiving-transactions.show', $transaction);
    }

    /**
     * Display the specified receiving transaction.
     */
    public function show(ReceivingTransaction $receivingTransaction): Response
    {
        $receivingTransaction->load([
            'fundNumber', 'release', 'releaseType', 'bank',
            'allocations.places.province', 'allocations.places.municipality',
            'allocations.places.barangay', 'allocations.places.bankBranch',
            'allocations.places.projects',
        ]);

        return Inertia::render('receiving-transactions/show', [
            'transaction' => [
                'id' => $receivingTransaction->id,
                'batch_number' => $receivingTransaction->batch_number,
                'fund_number' => $receivingTransaction->fundNumber->fund_number,
                'release_name' => $receivingTransaction->release->release_name,
                'release_type' => $receivingTransaction->releaseType?->release_type,
                'requires_allocation' => $receivingTransaction->requiresAllocation(),
                'saro_number' => $receivingTransaction->saro_number,
                'nca_number' => $receivingTransaction->nca_number,
                'total_amount' => (float) $receivingTransaction->total_amount,
                'bank_name' => $receivingTransaction->bank->bank_name,
                'transaction_date' => $receivingTransaction->transaction_date?->format('Y-m-d'),
                'status' => $receivingTransaction->status,
                'created_at' => $receivingTransaction->created_at?->format('M d, Y h:i A'),
            ],
            'allocations' => $receivingTransaction->allocations->map(fn (FundAllocation $allocation): array => [
                'id' => $allocation->id,
                'total' => $allocation->total_given_amount,
                'places' => $allocation->places->map(fn (AllottedPlace $place): array => [
                    'id' => $place->id,
                    'name' => $place->province?->province_name ?? $place->municipality?->municipality_name ?? $place->barangay?->barangay_name,
                    'level' => $place->province_id ? 'Province' : ($place->municipality_id ? 'Municipality' : 'Barangay'),
                    'branch' => $place->bankBranch->branch_name,
                    'amount' => $place->amount,
                    'projects' => $place->projects->map(fn ($project): array => [
                        'id' => $project->id,
                        'name' => $project->name,
                        'amount' => $project->amount,
                    ]),
                ]),
            ]),
        ]);
    }

    public function createAllocation(ReceivingTransaction $receivingTransaction): Response
    {
        $receivingTransaction->load(['release', 'bank']);
        abort_unless($receivingTransaction->requiresAllocation(), 404);

        return Inertia::render('receiving-transactions/allocation', [
            'transaction' => [
                'id' => $receivingTransaction->id,
                'batch_number' => $receivingTransaction->batch_number,
                'total_amount' => $receivingTransaction->total_amount,
                'bank_name' => $receivingTransaction->bank->bank_name,
            ],
            'branches' => $receivingTransaction->bank->branches()
                ->orderBy('branch_name')
                ->get(['id', 'branch_name']),
            'provinces' => Province::query()->orderBy('province_name')->get(['id', 'province_name']),
            'municipalities' => Municipality::query()
                ->whereNotNull('province_id')
                ->orderBy('municipality_name')
                ->get(['id', 'province_id', 'municipality_name']),
            'barangays' => Barangay::query()
                ->whereNotNull('municipality_id')
                ->orderBy('barangay_name')
                ->get(['id', 'municipality_id', 'barangay_name']),
        ]);
    }

    public function storeAllocation(StoreFundAllocationRequest $request, ReceivingTransaction $receivingTransaction): RedirectResponse
    {
        DB::transaction(function () use ($request, $receivingTransaction): void {
            $transaction = ReceivingTransaction::query()->with('release')->lockForUpdate()->findOrFail($receivingTransaction->id);
            abort_unless($transaction->requiresAllocation(), 404);

            $remaining = Amount::toCents($transaction->total_amount);
            foreach ($transaction->allocations()->cursor() as $existingAllocation) {
                $remaining -= Amount::toCents($existingAllocation->total_given_amount);
                if ($remaining < 0) {
                    throw ValidationException::withMessages(['places' => 'Existing allocations exceed the transaction amount.']);
                }
            }

            $total = 0;
            foreach ($request->validated('places') as $index => $place) {
                $branch = BankBranch::query()
                    ->whereKey($place['branchId'])
                    ->where('bank_id', $transaction->bank_id)
                    ->lockForUpdate()
                    ->first();

                if (! $branch) {
                    throw ValidationException::withMessages([
                        "places.$index.branchId" => 'The branch must belong to the transaction bank.',
                    ]);
                }

                $amount = Amount::toCents((string) $place['amount']);
                if ($amount > $remaining) {
                    throw ValidationException::withMessages(['places' => 'Place amounts exceed the remaining transaction amount.']);
                }
                $remaining -= $amount;
                $total += $amount;
            }

            $allocation = $transaction->allocations()->create([
                'bank_id' => $transaction->bank_id,
                'allocation_level_id' => null,
                'total_given_amount' => Amount::fromCents($total),
            ]);

            foreach ($request->validated('places') as $place) {
                $allottedPlace = $allocation->places()->create([
                    'province_id' => $place['level'] === 'Province' ? $place['provinceId'] : null,
                    'municipality_id' => $place['level'] === 'Municipality' ? $place['municipalityId'] : null,
                    'barangay_id' => $place['level'] === 'Barangay' ? $place['barangayId'] : null,
                    'bank_branch_id' => $place['branchId'],
                    'amount' => $place['amount'],
                ]);
                foreach ($place['projects'] as $project) {
                    $allottedPlace->projects()->create([
                        'name' => $project['name'],
                        'amount' => $project['amount'],
                    ]);
                }
            }

            if ($transaction->status !== 'Processed') {
                $transaction->update([
                    'status' => $remaining === 0 ? 'Allocated' : 'Partially Allocated',
                ]);
            }
        });

        return redirect()->route('receiving-transactions.show', $receivingTransaction);
    }

    /**
     * Remove the specified receiving transaction from storage.
     */
    public function destroy(ReceivingTransaction $receivingTransaction): RedirectResponse
    {
        if ($receivingTransaction->allocations()->exists()) {
            return back()->withErrors([
                'transaction' => 'Cannot delete a transaction that has fund allocations.',
            ]);
        }

        $receivingTransaction->delete();

        return redirect()->route('receiving-transactions.index')
            ->with('flash', ['success' => 'Transaction deleted successfully.']);
    }
}
