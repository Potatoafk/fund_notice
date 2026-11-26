<?php

namespace App\Http\Controllers;

use App\Models\FundAllocation;
use App\Models\ReceivingTransaction;
use App\Support\Amount;
use Inertia\Inertia;
use Inertia\Response;

class AllocatedReleaseController extends Controller
{
    public function index(): Response
    {
        $transactions = ReceivingTransaction::query()
            ->whereHas('allocations')
            ->with(['fundNumber', 'release', 'releaseType', 'bank', 'allocations'])
            ->latest()
            ->orderByDesc('id')
            ->get()
            ->map(function (ReceivingTransaction $transaction): array {
                $allocatedCents = $transaction->allocations->sum(
                    fn (FundAllocation $allocation): int => Amount::toCents($allocation->total_given_amount),
                );

                return [
                    'id' => $transaction->id,
                    'batch_number' => $transaction->batch_number,
                    'fund_number' => $transaction->fundNumber->fund_number,
                    'release_name' => $transaction->release->release_name,
                    'release_type' => $transaction->releaseType?->release_type,
                    'bank_name' => $transaction->bank->bank_name,
                    'saro_number' => $transaction->saro_number,
                    'nca_number' => $transaction->nca_number,
                    'transaction_date' => $transaction->transaction_date?->format('Y-m-d'),
                    'total_amount' => $transaction->total_amount,
                    'allocated_amount' => Amount::fromCents($allocatedCents),
                    'allocation_count' => $transaction->allocations->count(),
                ];
            });

        return Inertia::render('allocated-releases', [
            'transactions' => $transactions,
        ]);
    }
}
