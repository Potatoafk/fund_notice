<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReceivingTransactionRequest;
use App\Models\FundNumber;
use App\Models\ReceivingTransaction;
use Illuminate\Http\RedirectResponse;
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
            'nca_number' => $request->validated('nca_number'),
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
        $receivingTransaction->load(['fundNumber', 'release', 'releaseType', 'bank']);

        return Inertia::render('receiving-transactions/show', [
            'transaction' => [
                'id' => $receivingTransaction->id,
                'batch_number' => $receivingTransaction->batch_number,
                'fund_number' => $receivingTransaction->fundNumber->fund_number,
                'release_name' => $receivingTransaction->release->release_name,
                'release_type' => $receivingTransaction->releaseType?->release_type,
                'requires_allocation' => ! in_array($receivingTransaction->release->release_name, ['NTA', 'PGF', 'SSNT'], true),
                'saro_number' => $receivingTransaction->saro_number,
                'nca_number' => $receivingTransaction->nca_number,
                'total_amount' => (float) $receivingTransaction->total_amount,
                'bank_name' => $receivingTransaction->bank->bank_name,
                'transaction_date' => $receivingTransaction->transaction_date?->format('Y-m-d'),
                'status' => $receivingTransaction->status,
                'created_at' => $receivingTransaction->created_at?->format('M d, Y h:i A'),
            ],
        ]);
    }

    /**
     * Remove the specified receiving transaction from storage.
     */
    public function destroy(ReceivingTransaction $receivingTransaction): RedirectResponse
    {
        $receivingTransaction->delete();

        return redirect()->route('receiving-transactions.index')
            ->with('flash', ['success' => 'Transaction deleted successfully.']);
    }
}
