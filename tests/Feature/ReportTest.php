<?php

use App\Models\Admin;
use App\Models\AllocationProject;
use App\Models\AllottedPlace;
use App\Models\Barangay;
use App\Models\FundAllocation;
use App\Models\Municipality;
use App\Models\Province;
use App\Models\ReceivingTransaction;
use App\Models\Release;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;

uses(RefreshDatabase::class);

function allocatedTransaction(): ReceivingTransaction
{
    $transaction = ReceivingTransaction::factory()->create(['total_amount' => '1000.00']);
    $allocation = FundAllocation::factory()->create([
        'receiving_transaction_id' => $transaction->id,
        'allocation_level_id' => null,
        'bank_id' => $transaction->bank_id,
        'total_given_amount' => '600.00',
    ]);
    $province = Province::factory()->create(['province_name' => 'Cebu']);
    $municipality = Municipality::factory()->create(['province_id' => $province->id, 'municipality_name' => 'Carcar']);
    $barangay = Barangay::factory()->create(['municipality_id' => $municipality->id, 'barangay_name' => 'Poblacion']);
    $barangayPlace = AllottedPlace::factory()->create([
        'fund_allocation_id' => $allocation->id,
        'province_id' => null,
        'barangay_id' => $barangay->id,
        'amount' => '400.00',
    ]);
    AllocationProject::factory()->create(['allotted_place_id' => $barangayPlace->id, 'name' => 'Road', 'amount' => '150.00']);
    AllocationProject::factory()->create(['allotted_place_id' => $barangayPlace->id, 'name' => 'Bridge', 'amount' => '250.00']);
    AllottedPlace::factory()->create([
        'fund_allocation_id' => $allocation->id,
        'province_id' => $province->id,
        'amount' => '200.00',
    ]);

    return $transaction;
}

test('reports list every release, with direct releases at their full amount', function () {
    $transaction = allocatedTransaction();
    $direct = ReceivingTransaction::factory()->create([
        'release_id' => Release::factory()->create(['release_name' => 'NTA'])->id,
        'release_type_id' => null,
        'total_amount' => '250.00',
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('reports.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('reports/index')
            ->has('rows', 2)
            ->where('rows.1.id', $transaction->id)
            ->where('rows.1.place_count', 2)
            ->where('rows.1.project_count', 2)
            ->where('rows.1.allocated_amount', '600.00')
            ->where('rows.1.bank_name', $transaction->bank->bank_name)
            ->where('rows.0.id', $direct->id)
            ->where('rows.0.release_name', 'NTA')
            ->where('rows.0.project_count', 0)
            ->where('rows.0.allocated_amount', '250.00'));
});

test('a transaction report sheet lists its projects with the place hierarchy', function () {
    $transaction = allocatedTransaction();

    $this->actingAs(User::factory()->create())
        ->get(route('reports.show', $transaction))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('reports/show')
            ->where('transaction.id', $transaction->id)
            ->has('projects', 3)
            ->where('projects.0.level', 'Barangay')
            ->where('projects.0.province', 'Cebu')
            ->where('projects.0.municipality', 'Carcar')
            ->where('projects.0.barangay', 'Poblacion')
            ->where('projects.0.project_name', 'Road')
            ->where('projects.0.amount', '150.00')
            ->where('projects.1.project_name', 'Bridge')
            ->where('projects.2.level', 'Province')
            ->where('projects.2.project_name', null)
            ->where('projects.2.place_amount', '200.00'));
});

test('a transaction without allocations has no report sheet', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('reports.show', ReceivingTransaction::factory()->create()))
        ->assertNotFound();
});

test('report pages require a user session', function () {
    $transaction = allocatedTransaction();

    $this->get(route('reports.show', $transaction))->assertRedirect(route('login'));

    $this->actingAs(Admin::factory()->create(), 'admin')
        ->get(route('reports.show', $transaction))
        ->assertRedirect(route('login'));
});

test('exporting returns an xlsx workbook with transaction and project sheets', function () {
    $transaction = allocatedTransaction();
    $transaction->update(['batch_number' => '=1+1', 'saro_number' => '00123']);
    $transaction->fundNumber->update(['fund_number' => '01 101 407']);
    $direct = ReceivingTransaction::factory()->create([
        'release_id' => Release::factory()->create(['release_name' => 'NTA'])->id,
        'release_type_id' => null,
        'total_amount' => '250.00',
    ]);
    $other = ReceivingTransaction::factory()->create();
    FundAllocation::factory()->create([
        'receiving_transaction_id' => $other->id,
        'allocation_level_id' => null,
        'bank_id' => $other->bank_id,
    ]);

    $previousBinder = Cell::getValueBinder();
    $response = $this->actingAs(User::factory()->create())
        ->post(route('reports.export'), ['ids' => [$transaction->id, $direct->id]])
        ->assertOk()
        ->assertDownload('fund-report-'.now()->format('Y-m-d').'.xlsx');

    expect(Cell::getValueBinder())->toBe($previousBinder);
    $workbook = IOFactory::load($response->baseResponse->getFile()->getPathname());
    unlink($response->baseResponse->getFile()->getPathname());
    expect($workbook->getSheetNames())->toBe(['Transactions', 'Projects']);

    $transactions = $workbook->getSheet(0);
    expect($transactions->getHighestDataRow())->toBe(4)
        ->and($transactions->getCell('C2')->getValue())->toBe('NTA')
        ->and($transactions->getCell('L2')->getValue())->toEqual(250)
        ->and($transactions->getCell('E3')->getValue())->toBe('01 101 407')
        ->and($transactions->getCell('F3')->getValue())->toBe('00123')
        ->and($transactions->getCell('F3')->getDataType())->toBe(DataType::TYPE_STRING)
        ->and($transactions->getCell('B3')->getValue())->toBe('=1+1')
        ->and($transactions->getCell('B3')->getDataType())->toBe(DataType::TYPE_STRING)
        ->and($transactions->getCell('K3')->getValue())->toEqual(2)
        ->and($transactions->getCell('L3')->getValue())->toEqual(600)
        ->and($transactions->getCell('A4')->getValue())->toBe('Total')
        ->and($transactions->getCell('K4')->getValue())->toEqual(2)
        ->and($transactions->getCell('L4')->getValue())->toEqual(850)
        ->and($transactions->getStyle('L3')->getNumberFormat()->getFormatCode())->toBe('#,##0.00')
        ->and($transactions->getFreezePane())->toBe('A2')
        ->and($transactions->getAutoFilter()->getRange())->toBe('A1:L3')
        ->and($transactions->getStyle('A1')->getFont()->getBold())->toBeTrue()
        ->and($transactions->getStyle('A4')->getFont()->getBold())->toBeTrue();

    $projects = $workbook->getSheet(1);
    expect($projects->getHighestDataRow())->toBe(5)
        ->and($projects->getCell('A2')->getValue())->toEqual($transaction->id)
        ->and($projects->getCell('B2')->getDataType())->toBe(DataType::TYPE_STRING)
        ->and($projects->getCell('G2')->getValue())->toBe('Poblacion')
        ->and($projects->getCell('J2')->getValue())->toBe('Road')
        ->and($projects->getCell('J3')->getValue())->toBe('Bridge')
        ->and($projects->getCell('K3')->getValue())->toEqual(250)
        ->and($projects->getCell('I4')->getValue())->toEqual(200)
        ->and($projects->getCell('J4')->getValue())->toBeNull()
        ->and($projects->getCell('A5')->getValue())->toBe('Total')
        ->and($projects->getCell('K5')->getValue())->toEqual(400)
        ->and($projects->getStyle('K5')->getNumberFormat()->getFormatCode())->toBe('#,##0.00')
        ->and($projects->getAutoFilter()->getRange())->toBe('A1:K4');
    $workbook->disconnectWorksheets();
});

test('exporting a direct release without allocations includes an empty projects sheet and zero totals', function () {
    $transaction = ReceivingTransaction::factory()->create([
        'release_id' => Release::factory()->create(['release_name' => 'NTA'])->id,
        'release_type_id' => null,
        'total_amount' => '250.00',
    ]);

    $response = $this->actingAs(User::factory()->create())
        ->post(route('reports.export'), ['ids' => [$transaction->id]])
        ->assertOk();

    $workbook = IOFactory::load($response->baseResponse->getFile()->getPathname());
    unlink($response->baseResponse->getFile()->getPathname());
    $transactions = $workbook->getSheet(0);
    $projects = $workbook->getSheet(1);

    expect($transactions->getCell('J2')->getValue())->toEqual(0)
        ->and($transactions->getCell('K3')->getValue())->toEqual(0)
        ->and($transactions->getCell('L3')->getValue())->toEqual(250)
        ->and($projects->getCell('A2')->getValue())->toBe('Total')
        ->and($projects->getCell('K2')->getValue())->toEqual(0)
        ->and($projects->getAutoFilter()->getRange())->toBe('A1:K1');
    $workbook->disconnectWorksheets();
});

test('exporting validates the selected transactions and requires a user session', function () {
    $transaction = allocatedTransaction();

    $this->post(route('reports.export'), ['ids' => [$transaction->id]])->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->postJson(route('reports.export'), ['ids' => []])
        ->assertJsonValidationErrors('ids');

    $this->actingAs(User::factory()->create())
        ->postJson(route('reports.export'), ['ids' => [999999]])
        ->assertNotFound();
});
