<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\UserController;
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
        return Inertia::render('user/dashboard');
    }

    return redirect()->route('login');
})->name('dashboard');

Route::middleware(['auth:web'])->group(function () {
    Route::get('user/dashboard', function (Request $request) {
        return Inertia::render('user/dashboard');
    })->name('user.dashboard');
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
