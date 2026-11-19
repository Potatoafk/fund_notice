<?php

use App\Models\Admin;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('admins are redirected to the admin dashboard when using the shared dashboard route', function () {
    $admin = Admin::factory()->create();
    $this->actingAs($admin, 'admin');

    $this->get(route('dashboard'))
        ->assertRedirect(route('admin.dashboard'));
});

test('authenticated admins can visit the admin dashboard', function () {
    $admin = Admin::factory()->create();
    $this->actingAs($admin, 'admin');

    $this->get(route('admin.dashboard'))
        ->assertOk();
});
