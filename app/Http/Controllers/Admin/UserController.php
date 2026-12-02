<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/users', [
            'users' => User::query()
                ->orderBy('name')
                ->orderBy('id')
                ->paginate(15, ['id', 'name', 'email']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower($request->input('email'))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create($validated);
        PasswordBroker::broker('users')->deleteToken($user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'User account created.']);

        return to_route('admin.users.index');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower($request->input('email'))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'password' => ['nullable', 'required_with:password_confirmation', 'confirmed', Password::defaults()],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $previousUser = clone $user;
        $user->fill($validated);
        $emailChanged = $user->isDirty('email');
        $passwordChanged = $user->isDirty('password');

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailChanged || $passwordChanged) {
            PasswordBroker::broker('users')->deleteToken($previousUser);

            if ($emailChanged) {
                PasswordBroker::broker('users')->deleteToken($user);
            }
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'User account updated.']);

        return to_route('admin.users.index');
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();
        PasswordBroker::broker('users')->deleteToken($user);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'User account deleted.']);

        return to_route('admin.users.index');
    }
}
