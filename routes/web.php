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
    Route::get('user/transactions/{fundTransaction}/allocation', [FundAllocationController::class, 'create'])
        ->name('user.transactions.allocation.create');
    Route::post('user/transactions/{fundTransaction}/allocation', [FundAllocationController::class, 'store'])
        ->name('user.transactions.allocation.store');

    Route::get('user/notices', function () {
        return Inertia::render('user/notices');
    })->name('user.notices');

    Route::get('user/reports', function () {
        return Inertia::render('user/reports');
    })->name('user.reports');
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
