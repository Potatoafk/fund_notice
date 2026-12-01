<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AllocatedReleaseController;
use App\Http\Controllers\ReceivingTransactionController;
use App\Http\Controllers\ReleaseController;
use App\Http\Controllers\ReportController;
use App\Models\Release;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::inertia('/', 'welcome')->name('home');
Route::inertia('admin/login', 'auth/admin/login')->name('admin.login');
Route::post('admin/login', [AuthController::class, 'store'])->name('admin.login.store');
Route::post('admin/logout', [AuthController::class, 'destroy'])
    ->middleware('auth:admin')
    ->name('admin.logout');

Route::get('dashboard', function (Request $request) {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }

    if (Auth::guard('web')->check()) {
        return Inertia::render('user/dashboard', [
            'releases' => Release::query()
                ->orderBy('release_name')
                ->get(['id', 'release_name']),
        ]);
    }

    return redirect()->route('login');
})->name('dashboard');

Route::middleware(['auth:web'])->group(function () {
    Route::get('user/dashboard', function (Request $request) {
        return Inertia::render('user/dashboard', [
            'releases' => Release::query()
                ->orderBy('release_name')
                ->get(['id', 'release_name']),
        ]);
    })->name('user.dashboard');

    Route::get('releases/lgsf/types', [ReleaseController::class, 'lgsfTypes'])
        ->name('releases.lgsf.types');
    Route::get('releases/lgsf/types/{type}', [ReleaseController::class, 'sharedType'])
        ->name('releases.lgsf.shared');
    Route::get('releases/lgsf/types/shared/{type}', fn (string $type) => redirect()->route('releases.lgsf.shared', ['type' => $type]));
    Route::get('releases/{releaseName}', [ReleaseController::class, 'show'])
        ->name('releases.show');

    Route::get('receiving-transactions', [ReceivingTransactionController::class, 'index'])
        ->name('receiving-transactions.index');
    Route::get('allocated-releases', [AllocatedReleaseController::class, 'index'])
        ->name('allocated-releases.index');
    Route::post('receiving-transactions', [ReceivingTransactionController::class, 'store'])
        ->name('receiving-transactions.store');
    Route::get('receiving-transactions/{receivingTransaction}', [ReceivingTransactionController::class, 'show'])
        ->name('receiving-transactions.show');
    Route::get('receiving-transactions/{receivingTransaction}/allocation', [ReceivingTransactionController::class, 'createAllocation'])
        ->name('receiving-transactions.allocations.create');
    Route::post('receiving-transactions/{receivingTransaction}/allocation', [ReceivingTransactionController::class, 'storeAllocation'])
        ->name('receiving-transactions.allocations.store');
    Route::delete('receiving-transactions/{receivingTransaction}', [ReceivingTransactionController::class, 'destroy'])
        ->name('receiving-transactions.destroy');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('reports/{receivingTransaction}', [ReportController::class, 'show'])->name('reports.show');
});

Route::middleware(['auth:admin'])->group(function () {
    Route::get('admin/dashboard', function () {
        return Inertia::render('admin/dashboard', [
            'users' => User::query()->latest()->get(['id', 'name', 'email', 'created_at']),
        ]);
    })->name('admin.dashboard');

    Route::post('admin/users', [UserController::class, 'store'])->name('admin.users.store');
});

require __DIR__.'/settings.php';
