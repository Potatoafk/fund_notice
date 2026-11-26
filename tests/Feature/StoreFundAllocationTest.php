<?php

use App\Models\AllocationLevel;
use App\Models\BankBranch;
use App\Models\Barangay;
use App\Models\FundAllocation;
use App\Models\Municipality;
use App\Models\Province;
use App\Models\ReceivingTransaction;
use App\Models\Release;
use App\Models\User;
use Database\Seeders\AllocationLevelSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function allocationFixture(): array
{
    app(AllocationLevelSeeder::class)->run();
    $levels = AllocationLevel::query()->pluck('id', 'name');
    $transaction = ReceivingTransaction::factory()->create([
        'release_id' => Release::factory()->create(['release_name' => 'LGSF'])->id,
        'total_amount' => '1000.00',
        'status' => 'Pending',
    ]);
    $branch = BankBranch::factory()->create(['bank_id' => $transaction->bank_id]);
    $province = Province::factory()->create(['allocation_level_id' => $levels['Province']]);
    $municipality = Municipality::factory()->create([
        'allocation_level_id' => $levels['Municipality'],
        'province_id' => $province->id,
    ]);
    $barangay = Barangay::factory()->create([
        'allocation_level_id' => $levels['Barangay'],
        'municipality_id' => $municipality->id,
    ]);

    return compact('transaction', 'branch', 'province', 'municipality', 'barangay');
}

function allocationPlace(array $fixture): array
{
    return [
        'level' => 'Province',
        'provinceId' => (string) $fixture['province']->id,
        'municipalityId' => '',
        'barangayId' => '',
        'branchId' => (string) $fixture['branch']->id,
        'amount' => '0.10',
        'projects' => [['name' => 'Road', 'amount' => '0.10']],
    ];
}

test('users can save multiple places with branches and project breakdowns', function () {
    $fixture = allocationFixture();
    $secondBranch = BankBranch::factory()->create(['bank_id' => $fixture['transaction']->bank_id]);
    $province = allocationPlace($fixture);
    $municipality = array_replace($province, [
        'level' => 'Municipality',
        'municipalityId' => (string) $fixture['municipality']->id,
        'branchId' => (string) $secondBranch->id,
        'amount' => '0.20',
        'projects' => [['name' => 'Bridge', 'amount' => '0.20']],
    ]);
    $barangay = array_replace($municipality, [
        'level' => 'Barangay',
        'barangayId' => (string) $fixture['barangay']->id,
        'amount' => '999.70',
        'projects' => [
            ['name' => 'Water', 'amount' => '500.00'],
            ['name' => 'Health', 'amount' => '499.70'],
        ],
    ]);

    $this->actingAs(User::factory()->create())
        ->post(route('receiving-transactions.allocations.store', $fixture['transaction']), [
            'places' => [$province, $municipality, $barangay],
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('receiving-transactions.show', $fixture['transaction']));

    $allocation = $fixture['transaction']->allocations()->sole();
    expect($allocation->total_given_amount)->toBe('1000.00')
        ->and($allocation->bank_id)->toBe($fixture['transaction']->bank_id)
        ->and($allocation->places()->count())->toBe(3)
        ->and($fixture['transaction']->fresh()->status)->toBe('Allocated');
    $this->assertDatabaseHas('allotted_places', ['fund_allocation_id' => $allocation->id, 'province_id' => $fixture['province']->id, 'bank_branch_id' => $fixture['branch']->id]);
    $this->assertDatabaseHas('allotted_places', ['fund_allocation_id' => $allocation->id, 'municipality_id' => $fixture['municipality']->id, 'bank_branch_id' => $secondBranch->id]);
    $this->assertDatabaseHas('allotted_places', ['fund_allocation_id' => $allocation->id, 'barangay_id' => $fixture['barangay']->id]);
    $this->assertDatabaseHas('allocation_projects', ['name' => 'Health', 'amount' => '499.70']);

    $this->get(route('receiving-transactions.show', $fixture['transaction']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('allocations.0.total', '1000.00')
            ->where('transaction.status', 'Allocated')
            ->has('allocations.0.places', 3)
            ->where('allocations.0.places.2.projects.1.name', 'Health'));
});

test('transaction status follows partial and complete allocations', function () {
    $fixture = allocationFixture();
    $user = User::factory()->create();
    $place = allocationPlace($fixture);

    $this->actingAs($user)
        ->post(route('receiving-transactions.allocations.store', $fixture['transaction']), ['places' => [$place]])
        ->assertSessionHasNoErrors();

    expect($fixture['transaction']->fresh()->status)->toBe('Partially Allocated');
    $this->get(route('receiving-transactions.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->where('transactions.0.status', 'Partially Allocated'));

    $place['amount'] = '1000.00';
    $place['projects'][0]['amount'] = '1000.00';
    $this->post(route('receiving-transactions.allocations.store', $fixture['transaction']), ['places' => [$place]])
        ->assertSessionHasErrors('places');
    expect($fixture['transaction']->fresh()->status)->toBe('Partially Allocated')
        ->and($fixture['transaction']->allocations()->count())->toBe(1);

    $place['amount'] = '999.90';
    $place['projects'][0]['amount'] = '999.90';
    $this->post(route('receiving-transactions.allocations.store', $fixture['transaction']), ['places' => [$place]])
        ->assertSessionHasNoErrors();

    expect($fixture['transaction']->fresh()->status)->toBe('Allocated');
});

test('saving an allocation does not overwrite an existing processed status', function () {
    $fixture = allocationFixture();
    $fixture['transaction']->update(['status' => 'Processed']);

    $this->actingAs(User::factory()->create())
        ->post(route('receiving-transactions.allocations.store', $fixture['transaction']), ['places' => [allocationPlace($fixture)]])
        ->assertSessionHasNoErrors();

    expect($fixture['transaction']->fresh()->status)->toBe('Processed');
});

test('a branch from a different bank cannot be used', function () {
    $fixture = allocationFixture();
    $place = allocationPlace($fixture);
    $place['branchId'] = (string) BankBranch::factory()->create()->id;

    $this->actingAs(User::factory()->create())
        ->post(route('receiving-transactions.allocations.store', $fixture['transaction']), ['places' => [$place]])
        ->assertSessionHasErrors('places.0.branchId');
    expect($fixture['transaction']->allocations()->count())->toBe(0)
        ->and($fixture['transaction']->fresh()->status)->toBe('Pending');
});

test('place hierarchy and project limits are validated', function () {
    $fixture = allocationFixture();
    $otherProvince = Province::factory()->create(['allocation_level_id' => $fixture['province']->allocation_level_id]);
    $place = array_replace(allocationPlace($fixture), [
        'level' => 'Municipality',
        'provinceId' => (string) $otherProvince->id,
        'municipalityId' => (string) $fixture['municipality']->id,
        'projects' => [['name' => 'Road', 'amount' => '0.11']],
    ]);

    $this->actingAs(User::factory()->create())
        ->post(route('receiving-transactions.allocations.store', $fixture['transaction']), ['places' => [$place]])
        ->assertSessionHasErrors(['places.0.municipalityId', 'places.0.projects']);
    expect($fixture['transaction']->allocations()->count())->toBe(0);
});

test('place totals cannot exceed the remaining transaction amount', function () {
    $fixture = allocationFixture();
    FundAllocation::factory()->create([
        'receiving_transaction_id' => $fixture['transaction']->id,
        'allocation_level_id' => $fixture['province']->allocation_level_id,
        'bank_id' => $fixture['transaction']->bank_id,
        'total_given_amount' => '999.95',
    ]);
    $place = allocationPlace($fixture);

    $this->actingAs(User::factory()->create())
        ->post(route('receiving-transactions.allocations.store', $fixture['transaction']), ['places' => [$place]])
        ->assertSessionHasErrors('places');
    expect($fixture['transaction']->allocations()->count())->toBe(1);
    $this->assertDatabaseCount('allotted_places', 0);
});

test('invalid monetary precision is rejected', function () {
    $fixture = allocationFixture();
    $place = allocationPlace($fixture);
    $place['amount'] = '0.001';

    $this->actingAs(User::factory()->create())
        ->post(route('receiving-transactions.allocations.store', $fixture['transaction']), ['places' => [$place]])
        ->assertSessionHasErrors('places.0.amount');
    $this->assertDatabaseCount('fund_allocation', 0);
});

test('a barangay must belong to the selected municipality', function () {
    $fixture = allocationFixture();
    $otherMunicipality = Municipality::factory()->create([
        'allocation_level_id' => $fixture['municipality']->allocation_level_id,
        'province_id' => $fixture['province']->id,
    ]);
    $place = array_replace(allocationPlace($fixture), [
        'level' => 'Barangay',
        'municipalityId' => (string) $otherMunicipality->id,
        'barangayId' => (string) $fixture['barangay']->id,
    ]);

    $this->actingAs(User::factory()->create())
        ->post(route('receiving-transactions.allocations.store', $fixture['transaction']), ['places' => [$place]])
        ->assertSessionHasErrors('places.0.barangayId');
    $this->assertDatabaseCount('fund_allocation', 0);
});

test('recorded branches cannot be deleted while referenced', function () {
    $fixture = allocationFixture();
    $this->actingAs(User::factory()->create())
        ->post(route('receiving-transactions.allocations.store', $fixture['transaction']), ['places' => [allocationPlace($fixture)]])
        ->assertSessionHasNoErrors();

    expect(fn () => $fixture['branch']->delete())->toThrow(QueryException::class);
});

test('guests and direct releases cannot save allocations', function () {
    $fixture = allocationFixture();
    $data = ['places' => [allocationPlace($fixture)]];
    $url = route('receiving-transactions.allocations.store', $fixture['transaction']);
    $this->post($url, $data)->assertRedirect(route('login'));

    $fixture['transaction']->release->update(['release_name' => 'NTA']);
    $this->actingAs(User::factory()->create())->post($url, $data)->assertNotFound();
    $this->assertDatabaseCount('fund_allocation', 0);
});

test('the migration preserves existing allocations and their foreign keys', function () {
    $migration = require database_path('migrations/2026_11_25_065121_create_allotted_places_and_allocation_projects.php');
    $migration->down();
    $allocation = FundAllocation::factory()->create();
    $levelId = $allocation->allocation_level_id;
    $bankId = $allocation->bank_id;

    $migration->up();

    expect($allocation->fresh()->allocation_level_id)->toBe($levelId)
        ->and($allocation->fresh()->bank_id)->toBe($bankId)
        ->and(fn () => $allocation->update(['allocation_level_id' => 999999]))
        ->toThrow(QueryException::class);
});
