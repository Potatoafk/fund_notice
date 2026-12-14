<?php

namespace App\Http\Controllers;

use App\Models\ReceivingTransaction;
use App\Models\Release;
use Inertia\Inertia;
use Inertia\Response;

class UserDashboardController extends Controller
{
    public function index(): Response
    {
        $pendingTransactions = ReceivingTransaction::query()
            ->where('status', 'Pending')
            ->with(['fundNumber:id,fund_number', 'release:id,release_name'])
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (ReceivingTransaction $transaction): array => [
                'id' => $transaction->id,
                'batch_number' => $transaction->batch_number,
                'transaction_date' => $transaction->transaction_date?->format('Y-m-d'),
                'fund_number' => $transaction->fundNumber->fund_number,
                'release_name' => $transaction->release->release_name,
                'total_amount' => $transaction->total_amount,
            ]);

        return Inertia::render('user/dashboard', [
            'releases' => Release::query()
                ->orderBy('release_name')
                ->get(['id', 'release_name']),
            'pendingTransactions' => $pendingTransactions,
        ]);
    }
}
