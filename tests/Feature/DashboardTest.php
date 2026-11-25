<?php

use App\Models\Admin;
use App\Models\Release;
use App\Models\ReleaseType;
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

test('reports are available to authenticated users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('reports.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('reports/index'));
});

test('guests and admin-only sessions cannot access user reports', function () {
    $this->get(route('reports.index'))->assertRedirect(route('login'));

    $admin = Admin::factory()->create();
    $this->actingAs($admin, 'admin')
        ->get(route('reports.index'))
        ->assertRedirect(route('login'));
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

test('authenticated users can open the lgsf types page', function () {
    $user = User::factory()->create();
    $lgsf = Release::factory()->create(['release_name' => 'LGSF']);
    ReleaseType::factory()->create([
        'release_id' => $lgsf->id,
        'release_type' => 'FA',
    ]);

    $this->actingAs($user);

    $this->get(route('releases.lgsf.types'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('releases/lgsf/types')
            ->has('types', 1));
});

test('all lgsf types use the single release form', function () {
    $user = User::factory()->create();
    $lgsf = Release::factory()->create(['release_name' => 'LGSF']);

    foreach (['FA', 'FCF'] as $type) {
        ReleaseType::factory()->create([
            'release_id' => $lgsf->id,
            'release_type' => $type,
        ]);
    }

    $this->actingAs($user);

    $this->get(route('releases.lgsf.shared', ['type' => 'fa']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('releases/lgsf/shared')
            ->where('type', 'FA'));

    $this->get(route('releases.lgsf.shared', ['type' => 'fcf']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('releases/lgsf/shared')
            ->where('type', 'FCF'));

    $this->get('/releases/lgsf/types/special/fcf')
        ->assertNotFound();
});
