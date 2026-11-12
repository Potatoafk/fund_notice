<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFundTransactionRequest;
use App\Models\FundTransaction;
use App\Models\ReleaseType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FundTransactionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('user/transactions', [
            'releaseTypes' => ReleaseType::query()->orderBy('name')->get(['id', 'code', 'name']),
            'transactions' => FundTransaction::query()
                ->where('status', 'pending')
                ->with('releaseType:id,code,name')
                ->orderBy('created_at')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function store(StoreFundTransactionRequest $request): RedirectResponse
    {
        FundTransaction::create($request->validated());
        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Fund transaction saved.',
        ]);

        return to_route('user.transactions');
    }

    public function reports(Request $request): Response
    {
        $status = $request->string('status')->toString();

        abort_unless($status === '' || in_array($status, ['pending', 'allocated'], true), 422);

        return Inertia::render('user/reports', [
            'status' => $status,
            'transactions' => FundTransaction::query()
                ->with('releaseType:id,code,name')
                ->when($status !== '', fn ($query) => $query->where('status', $status))
                ->latest()
                ->get(),
        ]);
    }
}
