<?php

use App\Models\Admin;
use App\Models\Bank;
use App\Models\BankBranch;
use App\Models\Barangay;
use App\Models\FundAllocation;
use App\Models\FundNumber;
use App\Models\Municipality;
use App\Models\Province;
use App\Models\ReceivingTransaction;
use App\Models\Release;
use App\Models\ReleaseType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('allocated releases list only transactions with saved allocations and totals all allocations', function () {
    $release = Release::factory()->create(['release_name' => 'LGSF']);
    $releaseType = ReleaseType::factory()->create(['release_id' => $release->id, 'release_type' => 'FA']);
    $transaction = ReceivingTransaction::factory()->create([
        'release_id' => $release->id,
        'release_type_id' => $releaseType->id,
        'batch_number' => 'BATCH-001',
        'total_amount' => '100.00',
        'transaction_date' => '2026-11-25',
        'created_at' => '2026-11-25 12:00:00',
    ]);
    FundAllocation::factory()->create(['receiving_transaction_id' => $transaction->id, 'total_given_amount' => '0.10']);
    FundAllocation::factory()->create(['receiving_transaction_id' => $transaction->id, 'total_given_amount' => '0.20']);
    $secondTransaction = ReceivingTransaction::factory()->create([
        'release_id' => $release->id,
        'release_type_id' => null,
        'total_amount' => '500.00',
        'created_at' => '2026-11-25 13:00:00',
    ]);
    FundAllocation::factory()->create(['receiving_transaction_id' => $secondTransaction->id, 'total_given_amount' => '500.00']);
    ReceivingTransaction::factory()->create(['release_id' => $release->id]);

    $this->actingAs(User::factory()->create())
        ->get(route('allocated-releases.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('allocated-releases')
            ->has('transactions', 2)
            ->where('transactions.0.id', $secondTransaction->id)
            ->where('transactions.0.release_type', null)
            ->where('transactions.0.allocated_amount', '500.00')
            ->where('transactions.1.id', $transaction->id)
            ->where('transactions.1.batch_number', 'BATCH-001')
            ->where('transactions.1.release_name', 'LGSF')
            ->where('transactions.1.release_type', 'FA')
            ->where('transactions.1.fund_number', $transaction->fundNumber->fund_number)
            ->where('transactions.1.bank_name', $transaction->bank->bank_name)
            ->where('transactions.1.transaction_date', '2026-11-25')
            ->where('transactions.1.total_amount', '100.00')
            ->where('transactions.1.allocated_amount', '0.30')
            ->where('transactions.1.allocation_count', 2));
});

test('allocated releases page is empty when there are no saved allocations', function () {
    ReceivingTransaction::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('allocated-releases.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('allocated-releases')
            ->has('transactions', 0));
});

test('allocated releases require a user session', function () {
    $this->get(route('allocated-releases.index'))->assertRedirect(route('login'));

    $this->actingAs(Admin::factory()->create(), 'admin')
        ->get(route('allocated-releases.index'))
        ->assertRedirect(route('login'));
});

test('authenticated users can open the allocation form for an LGSF transaction', function () {
    $release = Release::factory()->create(['release_name' => 'LGSF']);
    $transaction = ReceivingTransaction::factory()->create(['release_id' => $release->id, 'total_amount' => '1200.50']);
    $province = Province::factory()->create();
    $municipality = Municipality::factory()->create(['province_id' => $province->id]);
    $barangay = Barangay::factory()->create(['municipality_id' => $municipality->id]);
    $branch = BankBranch::factory()->create(['bank_id' => $transaction->bank_id]);
    BankBranch::factory()->create();

    $this->get(route('receiving-transactions.allocations.create', $transaction))
        ->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->get(route('receiving-transactions.allocations.create', $transaction))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('receiving-transactions/allocation')
            ->where('transaction.id', $transaction->id)
            ->where('transaction.total_amount', '1200.50')
            ->where('provinces.0.id', $province->id)
            ->where('municipalities.0.province_id', $province->id)
            ->where('barangays.0.municipality_id', $municipality->id)
            ->where('transaction.bank_name', $transaction->bank->bank_name)
            ->has('branches', 1)
            ->where('branches.0.id', $branch->id));
});

test('direct releases cannot open the allocation form', function (string $name) {
    $release = Release::factory()->create(['release_name' => $name]);
    $transaction = ReceivingTransaction::factory()->create(['release_id' => $release->id]);

    $this->actingAs(User::factory()->create())
        ->get(route('receiving-transactions.allocations.create', $transaction))
        ->assertNotFound();
})->with(['NTA', 'PGF', 'SSNT']);

test('a receiving transaction belongs to its fund release type and bank', function () {
    $fundNumber = FundNumber::factory()->create();
    $release = Release::factory()->create(['release_name' => 'LGSF']);
    $releaseType = ReleaseType::factory()->create([
        'release_id' => $release->id,
        'release_type' => 'FA',
    ]);
    $bank = Bank::factory()->create(['bank_name' => 'LBP']);

    $transaction = ReceivingTransaction::factory()->create([
        'batch_number' => 'BATCH-2026-01',
        'fund_number_id' => $fundNumber->id,
        'release_id' => $release->id,
        'release_type_id' => $releaseType->id,
        'saro_number' => 'SARO-2026-0001',
        'nca_number' => 'NCA-2026-0001',
        'total_amount' => 125000.50,
        'bank_id' => $bank->id,
        'transaction_date' => '2026-11-24',
        'status' => 'Pending',
    ]);

    expect($transaction->batch_number)->toBe('BATCH-2026-01');
    expect($transaction->fundNumber->fund_number)->toBe($fundNumber->fund_number);
    expect($transaction->release->release_name)->toBe('LGSF');
    expect($transaction->releaseType->release_type)->toBe('FA');
    expect($transaction->saro_number)->toBe('SARO-2026-0001');
    expect($transaction->nca_number)->toBe('NCA-2026-0001');
    expect($transaction->bank->bank_name)->toBe('LBP');
    expect($transaction->status)->toBe('Pending');
});

test('lgsf form provides existing fund numbers and banks to the page', function () {
    $user = User::factory()->create();
    $release = Release::factory()->create(['release_name' => 'LGSF']);
    $releaseType = ReleaseType::factory()->create([
        'release_id' => $release->id,
        'release_type' => 'FA',
    ]);
    FundNumber::factory()->create(['fund_number' => '101-102']);
    Bank::factory()->create(['bank_name' => 'Land Bank of the Philippines']);

    $this->actingAs($user)
        ->get(route('releases.lgsf.shared', ['type' => 'fa']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('releases/lgsf/shared')
            ->where('releaseName', 'LGSF')
            ->where('type', 'FA')
            ->has('fundNumbers', 1)
            ->has('banks', 1)
            ->has('defaultDate'));
});

test('direct releases can record a transaction without allocation or a release type', function (string $releaseName) {
    $user = User::factory()->create();
    $release = Release::factory()->create(['release_name' => $releaseName]);
    $fundNumber = FundNumber::factory()->create(['fund_number' => '01 101 407']);
    $bank = Bank::factory()->create(['bank_name' => 'LBP']);

    $this->actingAs($user)
        ->get(route('releases.show', ['releaseName' => strtolower($releaseName)]))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('releases/show')
            ->where('releaseName', $releaseName)
            ->where('release.id', $release->id)
            ->where('releaseType', null)
            ->where('type', null)
            ->where('fundNumbers.0', $fundNumber->fund_number)
            ->where('banks.0.id', $bank->id)
            ->has('defaultDate'));

    $response = $this->post(route('receiving-transactions.store'), [
        'batch_number' => 'BATCH-001',
        'fund_number' => $fundNumber->fund_number,
        'release_id' => $release->id,
        'release_type_id' => '',
        'total_amount' => '500000.75',
        'bank_id' => $bank->id,
        'transaction_date' => '2026-11-24',
        'saro_number' => 'SARO-001',
        'saro_date' => '2026-10-01',
        'nca_number' => 'NCA-001',
        'nca_date' => '2026-10-02',
    ]);

    $transaction = ReceivingTransaction::query()->sole();

    $response->assertRedirect(route('receiving-transactions.show', $transaction));
    expect($transaction->release_id)->toBe($release->id)
        ->and($transaction->release_type_id)->toBeNull()
        ->and($transaction->total_amount)->toBe('500000.75')
        ->and($transaction->status)->toBe('Pending');

    $this->get(route('receiving-transactions.show', $transaction))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('receiving-transactions/show')
            ->where('transaction.release_name', $releaseName)
            ->where('transaction.release_type', null)
            ->where('transaction.requires_allocation', false));
})->with(['NTA', 'PGF', 'SSNT']);

test('a release type must belong to the selected release', function () {
    $user = User::factory()->create();
    $release = Release::factory()->create(['release_name' => 'NTA']);
    $otherRelease = Release::factory()->create(['release_name' => 'LGSF']);
    $releaseType = ReleaseType::factory()->create(['release_id' => $otherRelease->id]);
    $bank = Bank::factory()->create();

    $this->actingAs($user)->post(route('receiving-transactions.store'), [
        'fund_number' => '01 101 407',
        'release_id' => $release->id,
        'release_type_id' => $releaseType->id,
        'total_amount' => '100.00',
        'bank_id' => $bank->id,
        'transaction_date' => '2026-11-24',
        'saro_number' => 'SARO-001',
        'saro_date' => '2026-10-01',
        'nca_number' => 'NCA-001',
        'nca_date' => '2026-10-02',
    ])->assertSessionHasErrors('release_type_id');

    expect(ReceivingTransaction::query()->count())->toBe(0);
});

test('a transaction requires valid SARO and NCA dates', function () {
    $release = Release::factory()->create(['release_name' => 'NTA']);
    $bank = Bank::factory()->create();

    $this->actingAs(User::factory()->create())
        ->post(route('receiving-transactions.store'), [
            'fund_number' => '01 101 407',
            'release_id' => $release->id,
            'total_amount' => '100.00',
            'bank_id' => $bank->id,
            'transaction_date' => '2026-11-24',
            'saro_number' => 'SARO-001',
            'saro_date' => 'not-a-date',
            'nca_number' => 'NCA-001',
        ])
        ->assertSessionHasErrors(['saro_date', 'nca_date']);

    expect(ReceivingTransaction::query()->count())->toBe(0);
});

test('users can create a receiving transaction with an existing fund number and are redirected to its page', function () {
    $user = User::factory()->create();
    $release = Release::factory()->create(['release_name' => 'LGSF']);
    $releaseType = ReleaseType::factory()->create([
        'release_id' => $release->id,
        'release_type' => 'FA',
    ]);
    $existingFund = FundNumber::factory()->create(['fund_number' => '101-102']);
    $bank = Bank::factory()->create(['bank_name' => 'Land Bank of the Philippines']);

    $response = $this->actingAs($user)->post(route('receiving-transactions.store'), [
        'batch_number' => 'BATCH-001',
        'fund_number' => '101-102',
        'total_amount' => 500000.75,
        'bank_id' => $bank->id,
        'transaction_date' => '2026-11-24',
        'saro_number' => 'SARO-BMB-D-26-0001234',
        'saro_date' => '2026-10-01',
        'nca_number' => 'NCA-BMB-D-26-0005678',
        'nca_date' => '2026-10-02',
        'release_id' => $release->id,
        'release_type_id' => $releaseType->id,
    ]);

    $transaction = ReceivingTransaction::first();
    expect($transaction)->not->toBeNull();
    expect($transaction->batch_number)->toBe('BATCH-001');
    expect($transaction->fund_number_id)->toBe($existingFund->id);
    expect($transaction->total_amount)->toBe('500000.75');
    expect($transaction->saro_number)->toBe('SARO-BMB-D-26-0001234');
    expect($transaction->nca_number)->toBe('NCA-BMB-D-26-0005678');
    expect($transaction->saro_date->format('Y-m-d'))->toBe('2026-10-01');
    expect($transaction->nca_date->format('Y-m-d'))->toBe('2026-10-02');
    expect($transaction->status)->toBe('Pending');

    $response->assertRedirect(route('receiving-transactions.show', $transaction));
});

test('users can create a receiving transaction with a new fund number that gets saved to the database', function () {
    $user = User::factory()->create();
    $release = Release::factory()->create(['release_name' => 'LGSF']);
    $releaseType = ReleaseType::factory()->create([
        'release_id' => $release->id,
        'release_type' => 'FA',
    ]);
    $bank = Bank::factory()->create(['bank_name' => 'Land Bank of the Philippines']);

    expect(FundNumber::where('fund_number', 'NEW-FUND-999')->exists())->toBeFalse();

    $response = $this->actingAs($user)->post(route('receiving-transactions.store'), [
        'batch_number' => 'BATCH-002',
        'fund_number' => 'NEW-FUND-999',
        'total_amount' => 750000.00,
        'bank_id' => $bank->id,
        'transaction_date' => '2026-11-24',
        'saro_number' => 'SARO-2026-9999',
        'saro_date' => '2026-10-01',
        'nca_number' => 'NCA-2026-9999',
        'nca_date' => '2026-10-02',
        'release_id' => $release->id,
        'release_type_id' => $releaseType->id,
    ]);

    $newFund = FundNumber::where('fund_number', 'NEW-FUND-999')->first();
    expect($newFund)->not->toBeNull();

    $transaction = ReceivingTransaction::where('batch_number', 'BATCH-002')->first();
    expect($transaction)->not->toBeNull();
    expect($transaction->fund_number_id)->toBe($newFund->id);

    $response->assertRedirect(route('receiving-transactions.show', $transaction));
});

test('authenticated users can view the receiving transaction details page', function () {
    $user = User::factory()->create();
    $fundNumber = FundNumber::factory()->create(['fund_number' => '101-102']);
    $release = Release::factory()->create(['release_name' => 'LGSF']);
    $releaseType = ReleaseType::factory()->create([
        'release_id' => $release->id,
        'release_type' => 'FA',
    ]);
    $bank = Bank::factory()->create(['bank_name' => 'Land Bank of the Philippines']);

    $transaction = ReceivingTransaction::factory()->create([
        'batch_number' => 'BATCH-003',
        'fund_number_id' => $fundNumber->id,
        'release_id' => $release->id,
        'release_type_id' => $releaseType->id,
        'saro_number' => 'SARO-2026-1234',
        'nca_number' => 'NCA-2026-1234',
        'total_amount' => 1250000.00,
        'bank_id' => $bank->id,
        'transaction_date' => '2026-11-24',
        'status' => 'Pending',
    ]);

    $this->actingAs($user)
        ->get(route('receiving-transactions.show', $transaction))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('receiving-transactions/show')
            ->where('transaction.id', $transaction->id)
            ->where('transaction.batch_number', 'BATCH-003')
            ->where('transaction.fund_number', '101-102')
            ->where('transaction.saro_number', 'SARO-2026-1234')
            ->where('transaction.nca_number', 'NCA-2026-1234')
            ->where('transaction.requires_allocation', true)
            ->where('transaction.bank_name', 'Land Bank of the Philippines'));
});
