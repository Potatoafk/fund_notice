<?php

use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

test('admins can view a paginated list of user accounts without credentials', function () {
    User::factory()->count(16)->create();

    $this->actingAs(Admin::factory()->create(), 'admin')
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/users')
            ->has('users.data', 15)
            ->where('users.total', 16)
            ->missing('users.data.0.password')
            ->missing('users.data.0.two_factor_secret'));
});

test('admins can create user accounts with a hashed password', function () {
    $previousAccount = User::factory()->make(['email' => 'employee@example.com']);
    $token = Password::broker('users')->createToken($previousAccount);

    $this->actingAs(Admin::factory()->create(), 'admin')
        ->post(route('admin.users.store'), [
            'name' => 'New Employee',
            'email' => 'Employee@Example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.users.index'));

    $user = User::where('email', 'employee@example.com')->firstOrFail();
    expect($user->name)->toBe('New Employee')
        ->and(Hash::check('password123', $user->password))->toBeTrue()
        ->and(Password::broker('users')->tokenExists($user, $token))->toBeFalse();
});

test('account creation rejects duplicate emails and invalid passwords', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->actingAs(Admin::factory()->create(), 'admin')
        ->post(route('admin.users.store'), [
            'name' => 'New Employee',
            'email' => 'Taken@Example.com',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])
        ->assertSessionHasErrors(['email', 'password']);

    expect(User::count())->toBe(1);
});

test('admins can update details without changing the password', function () {
    $user = User::factory()->create(['email' => 'old@example.com']);
    $password = $user->password;
    $oldToken = Password::broker('users')->createToken($user);
    $previousAccount = User::factory()->make(['email' => 'new@example.com']);
    $newToken = Password::broker('users')->createToken($previousAccount);

    $this->actingAs(Admin::factory()->create(), 'admin')
        ->post(route('admin.users.update', $user).'?_method=PATCH', [
            'name' => 'Updated Employee',
            'email' => 'New@Example.com',
            'password' => '',
            'password_confirmation' => '',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.users.index'));

    $user->refresh();
    expect($user->name)->toBe('Updated Employee')
        ->and($user->email)->toBe('new@example.com')
        ->and($user->password)->toBe($password)
        ->and($user->email_verified_at)->toBeNull()
        ->and(Password::broker('users')->tokenExists($previousAccount, $newToken))->toBeFalse();
    $user->email = 'old@example.com';
    expect(Password::broker('users')->tokenExists($user, $oldToken))->toBeFalse();
});

test('admins can change a password while keeping the same email', function () {
    $user = User::factory()->create();
    $token = Password::broker('users')->createToken($user);

    $this->actingAs(Admin::factory()->create(), 'admin')
        ->patch(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.users.index'));

    expect(Hash::check('newpassword123', $user->fresh()->password))->toBeTrue()
        ->and($user->fresh()->email_verified_at)->not->toBeNull()
        ->and(Password::broker('users')->tokenExists($user, $token))->toBeFalse();
});

test('account updates reject another users email and mismatched passwords', function () {
    $user = User::factory()->create();
    $other = User::factory()->create(['email' => 'taken@example.com']);
    $password = $user->password;

    $this->actingAs(Admin::factory()->create(), 'admin')
        ->patch(route('admin.users.update', $user), [
            'name' => 'Changed Name',
            'email' => strtoupper($other->email),
            'password' => 'newpassword123',
            'password_confirmation' => 'different',
        ])
        ->assertSessionHasErrors(['email', 'password']);

    expect($user->fresh()->name)->toBe($user->name)
        ->and($user->fresh()->password)->toBe($password);
});

test('a password confirmation without a new password is rejected', function () {
    $user = User::factory()->create();

    $this->actingAs(Admin::factory()->create(), 'admin')
        ->patch(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'password' => '',
            'password_confirmation' => 'newpassword123',
        ])
        ->assertSessionHasErrors('password');
});

test('admins can delete user accounts', function () {
    $user = User::factory()->create();
    $token = Password::broker('users')->createToken($user);

    $this->actingAs(Admin::factory()->create(), 'admin')
        ->post(route('admin.users.destroy', $user).'?_method=DELETE')
        ->assertRedirect(route('admin.users.index'));

    $this->assertModelMissing($user);
    expect(Password::broker('users')->tokenExists($user, $token))->toBeFalse();
});

test('guests and regular users cannot manage user accounts', function (string $method, string $route) {
    $user = User::factory()->create();
    $url = route($route, $user);

    $this->$method($url)->assertRedirect(route('admin.login'));

    $this->actingAs(User::factory()->create())
        ->$method($url)
        ->assertRedirect(route('admin.login'));

    $this->assertModelExists($user);
})->with([
    ['post', 'admin.users.store'],
    ['patch', 'admin.users.update'],
    ['delete', 'admin.users.destroy'],
]);

test('missing user accounts cannot be updated or deleted', function (string $method, string $route) {
    $this->actingAs(Admin::factory()->create(), 'admin')
        ->$method(route($route, 99999))
        ->assertNotFound();
})->with([
    ['patch', 'admin.users.update'],
    ['delete', 'admin.users.destroy'],
]);
