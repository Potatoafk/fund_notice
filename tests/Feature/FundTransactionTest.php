<?php

use App\Models\FundTransaction;
use App\Models\Municipality;
use App\Models\Province;
use App\Models\ReleaseType;
use App\Models\User;

test('authenticated users can view fund transactions and LGSF types', function () {
    $user = User::factory()->create();
    ReleaseType::factory()->create([
        'code' => 'LGSF-FA',
        'name' => 'LGSF - Financial Assistance',
    ]);

    $response = $this->actingAs($user)->get(route('user.transactions'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('user/transactions')
        ->has('releaseTypes', 1)
        ->has('transactions', 0));
});

test('saved transactions only shows pending transactions in queue order', function () {
    $user = User::factory()->create();
    $releaseType = ReleaseType::factory()->create([
        'code' => 'LGSF-FA',
        'name' => 'LGSF - Financial Assistance',
    ]);
    $pendingOlder = FundTransaction::factory()->create([
        'release_type_id' => $releaseType->id,
        'status' => 'pending',
        'created_at' => now()->subMinute(),
    ]);
    FundTransaction::factory()->create([
        'release_type_id' => $releaseType->id,
        'status' => 'allocated',
        'created_at' => now()->addMinute(),
    ]);
    $pendingNewer = FundTransaction::factory()->create([
        'release_type_id' => $releaseType->id,
        'status' => 'pending',
        'created_at' => now(),
    ]);

    $response = $this->actingAs($user)->get(route('user.transactions'));

    $response->assertInertia(fn ($page) => $page
        ->has('transactions', 2)
        ->where('transactions.0.id', $pendingOlder->id)
        ->where('transactions.1.id', $pendingNewer->id));
});

test('authenticated users can view and filter transaction reports by status', function () {
    $user = User::factory()->create();
    $releaseType = ReleaseType::factory()->create([
        'code' => 'LGSF-FA',
        'name' => 'LGSF - Financial Assistance',
    ]);
    FundTransaction::factory()->create([
        'release_type_id' => $releaseType->id,
        'status' => 'pending',
    ]);
    FundTransaction::factory()->create([
        'release_type_id' => $releaseType->id,
        'status' => 'allocated',
    ]);

    $response = $this->actingAs($user)->get(route('user.reports', ['status' => 'allocated']));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('user/reports')
        ->where('status', 'allocated')
        ->has('transactions', 1)
        ->where('transactions.0.status', 'allocated'));
});

test('authenticated users can save a fund transaction under an LGSF type', function () {
    $user = User::factory()->create();
    $releaseType = ReleaseType::factory()->create([
        'code' => 'LGSF-FA',
        'name' => 'LGSF - Financial Assistance',
    ]);

    $response = $this->actingAs($user)->post(route('user.transactions.store'), [
        'release_type_id' => $releaseType->id,
        'batch' => 'BATCH-001',
        'fund_number' => 'FUND-00001',
        'amount' => '125000.50',
        'transaction_date' => '2026-11-11',
        'description' => 'Initial fund transaction',
    ]);

    $response->assertRedirect(route('user.transactions'));
    $this->assertDatabaseHas('fund_transactions', [
        'release_type_id' => $releaseType->id,
        'batch' => 'BATCH-001',
        'fund_number' => 'FUND-00001',
        'amount' => '125000.50',
    ]);
});

test('guests cannot save fund transactions', function () {
    $response = $this->post(route('user.transactions.store'), []);

    $response->assertRedirect(route('login'));
});

test('users can save allocations at different levels for one transaction', function () {
    $user = User::factory()->create();
    $releaseType = ReleaseType::factory()->create([
        'code' => 'LGSF-FA',
        'name' => 'LGSF - Financial Assistance',
    ]);
    $transaction = FundTransaction::factory()->create([
        'release_type_id' => $releaseType->id,
        'amount' => '1000.00',
    ]);
    $province = Province::factory()->create();
    $municipality = Municipality::factory()->create([
        'province_id' => $province->id,
    ]);

    $response = $this->actingAs($user)->post(
        route('user.transactions.allocation.store', $transaction),
        [
            'allocations' => [
                [
                    'allocation_level' => 'province',
                    'province_id' => $province->id,
                    'projects' => [
                        ['name' => 'Province project', 'amount' => '600.00'],
                    ],
                ],
                [
                    'allocation_level' => 'municipality',
                    'municipality_id' => $municipality->id,
                    'projects' => [
                        ['name' => 'Municipality project', 'amount' => '400.00'],
                    ],
                ],
            ],
        ],
    );

    $response->assertRedirect(route('user.transactions'));
    $this->assertDatabaseCount('fund_allocations', 2);
    $this->assertDatabaseHas('fund_allocations', [
        'fund_transaction_id' => $transaction->id,
        'allocation_level' => 'province',
        'province_id' => $province->id,
        'amount' => '600.00',
    ]);
    $this->assertDatabaseHas('fund_allocations', [
        'fund_transaction_id' => $transaction->id,
        'allocation_level' => 'municipality',
        'municipality_id' => $municipality->id,
        'amount' => '400.00',
    ]);
    $this->assertDatabaseCount('allocation_projects', 2);
});

test('users cannot save allocations when project totals do not match the transaction', function () {
    $user = User::factory()->create();
    $transaction = FundTransaction::factory()->create([
        'amount' => '1000.00',
    ]);
    $province = Province::factory()->create();

    $response = $this->actingAs($user)->post(
        route('user.transactions.allocation.store', $transaction),
        [
            'allocations' => [
                [
                    'allocation_level' => 'province',
                    'province_id' => $province->id,
                    'projects' => [
                        ['name' => 'Incomplete project', 'amount' => '999.99'],
                    ],
                ],
            ],
        ],
    );

    $response->assertStatus(422);
    $this->assertDatabaseCount('fund_allocations', 0);
});
