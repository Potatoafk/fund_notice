<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\FundAllocationController;
use App\Http\Controllers\FundTransactionController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::inertia('/', 'welcome')->name('home');
Route::inertia('admin/login', 'auth/admin/login')->name('admin.login');
Route::post('admin/login', [AuthController::class, 'store'])->name('admin.login.store');
Route::post('admin/logout', [AuthController::class, 'destroy'])
    ->middleware('auth:admin')
    ->name('admin.logout');

Route::middleware(['auth:web'])->group(function () {
    Route::get('dashboard', function (Request $request) {
        return Inertia::render('user/dashboard');
    })->name('dashboard');

    Route::get('user/dashboard', function (Request $request) {
        return Inertia::render('user/dashboard');
    })->name('user.dashboard');

    Route::get('user/transactions', [FundTransactionController::class, 'index'])
        ->name('user.transactions');
    Route::post('user/transactions', [FundTransactionController::class, 'store'])
        ->name('user.transactions.store');
    Route::get('user/transactions/{fundTransaction}', [FundTransactionController::class, 'show'])
        ->name('user.transactions.show');
    Route::get('user/transactions/{fundTransaction}/edit', [FundTransactionController::class, 'edit'])
        ->name('user.transactions.edit');
    Route::put('user/transactions/{fundTransaction}', [FundTransactionController::class, 'update'])
        ->name('user.transactions.update');
    Route::delete('user/transactions/{fundTransaction}', [FundTransactionController::class, 'destroy'])
        ->name('user.transactions.destroy');
    Route::get('user/transactions/{fundTransaction}/allocation', [FundAllocationController::class, 'create'])
        ->name('user.transactions.allocation.create');
    Route::post('user/transactions/{fundTransaction}/allocation', [FundAllocationController::class, 'store'])
        ->name('user.transactions.allocation.store');

    Route::get('user/notices', function () {
        return Inertia::render('user/notices');
    })->name('user.notices');

    Route::get('user/reports', [FundTransactionController::class, 'reports'])
        ->name('user.reports');
    Route::get('user/processed-transactions', [FundTransactionController::class, 'processed'])
        ->name('user.processed-transactions');
});

Route::middleware(['auth:admin'])->group(function () {
    Route::get('admin/dashboard', function () {
        return Inertia::render('admin/dashboard', [
            'users' => User::query()->latest()->get(['id', 'name', 'email', 'created_at']),
        ]);
    })->name('admin.dashboard');

    Route::inertia('admin/users', 'admin/users')->name('admin.users');
    Route::inertia('admin/transactions', 'admin/transactions')->name('admin.transactions');
    Route::inertia('admin/processed-transactions', 'admin/processed-transactions')
        ->name('admin.processed-transactions');
    Route::inertia('admin/notices', 'admin/notices')->name('admin.notices');
    Route::inertia('admin/reports', 'admin/reports')->name('admin.reports');

    Route::post('admin/users', [UserController::class, 'store'])->name('admin.users.store');
});

require __DIR__.'/settings.php';
