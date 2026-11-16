<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFundTransactionRequest;
use App\Models\FundTransaction;
use App\Models\ReleaseType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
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

    public function processed(): Response
    {
        return Inertia::render('user/processed-transactions', [
            'transactions' => FundTransaction::query()
                ->where('status', 'allocated')
                ->with('releaseType:id,code,name')
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function show(FundTransaction $fundTransaction): Response
    {
        return Inertia::render('user/transactions/show', [
            'transaction' => $fundTransaction->load([
                'releaseType:id,code,name',
                'allocations.bank:id,name',
                'allocations.nca:id,nca_number',
                'allocations.province:id,name',
                'allocations.municipality:id,name',
                'allocations.barangay:id,name',
                'allocations.projects:id,fund_allocation_id,name,amount',
            ]),
        ]);
    }

    public function edit(FundTransaction $fundTransaction): Response
    {
        return Inertia::render('user/transactions/edit', [
            'transaction' => $fundTransaction->load('releaseType:id,code,name'),
            'releaseTypes' => ReleaseType::query()->orderBy('name')->get(['id', 'code', 'name']),
        ]);
    }

    public function update(StoreFundTransactionRequest $request, FundTransaction $fundTransaction): RedirectResponse
    {
        $validated = $request->validated();

        if (
            $fundTransaction->status === 'allocated'
            && number_format((float) $validated['amount'], 2, '.', '') !== number_format((float) $fundTransaction->amount, 2, '.', '')
        ) {
            throw ValidationException::withMessages([
                'amount' => 'The amount cannot be changed after this transaction has been allocated.',
            ]);
        }

        $fundTransaction->update($validated);
        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Fund transaction updated.',
        ]);

        return to_route('user.processed-transactions');
    }

    public function destroy(FundTransaction $fundTransaction): RedirectResponse
    {
        $fundTransaction->delete();
        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Fund transaction deleted.',
        ]);

        return to_route('user.processed-transactions');
    }
}
