<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFundTransactionRequest;
use App\Models\FundTransaction;
use App\Models\ReleaseType;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class FundTransactionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('user/transactions', [
            'releaseTypes' => ReleaseType::query()->orderBy('name')->get(['id', 'code', 'name']),
            'transactions' => FundTransaction::query()
                ->with('releaseType:id,code,name')
                ->latest()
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
}
