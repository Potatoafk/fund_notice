<?php

use App\Models\Barangay;
use App\Models\Municipality;
use App\Models\Province;
use Database\Seeders\AllocationLevelSeeder;
use Database\Seeders\BankBranchSeeder;
use Database\Seeders\BankSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LocationDirectorySeeder;
use Database\Seeders\MunicipalitySeeder;
use Database\Seeders\ProvinceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;

uses(RefreshDatabase::class);

test('the main database seeder saves structured and legacy official names without model events', function () {
    $this->seed(DatabaseSeeder::class);

    $province = Province::where('province_name', 'Leyte')->sole();
    $municipality = Municipality::where('province_id', $province->id)->where('municipality_name', 'LEYTE')->sole();
    $barangay = Barangay::where('municipality_id', $municipality->id)->where('barangay_name', 'Baco')->sole();

    expect($province->governor_name)->toBe('CARLOS JERICHO L. PETILLA')
        ->and($province->official_name)->toBe($province->governor_name)
        ->and($municipality->mayor_name)->toBe('JED C. GRANADOS')
        ->and($municipality->official_name)->toBe($municipality->mayor_name)
        ->and($barangay->chairman_name)->toBe('EDGAR V. DELA ROSA')
        ->and($barangay->official_name)->toBe($barangay->chairman_name);
});

test('the directory links officials and banks to the correct locations and can be seeded again', function () {
    $this->seed([
        AllocationLevelSeeder::class,
        ProvinceSeeder::class,
        MunicipalitySeeder::class,
        BankSeeder::class,
        BankBranchSeeder::class,
        LocationDirectorySeeder::class,
    ]);

    $province = Province::where('province_name', 'Leyte')->sole();
    $municipality = Municipality::where('province_id', $province->id)->where('municipality_name', 'LEYTE')->sole();
    $barangay = Barangay::where('municipality_id', $municipality->id)->where('barangay_name', 'Palarao')->sole();
    $borongan = Municipality::where('municipality_name', 'BORONGAN CITY')->sole();
    $alangAlang = Barangay::where('municipality_id', $borongan->id)->where('barangay_name', 'Alang-alang')->sole();
    $kawayan = Municipality::where('municipality_name', 'KAWAYAN')->sole();
    $balangiga = Municipality::where('municipality_name', 'BALANGIGA')->sole();

    expect($province->governor_name)->toBe('CARLOS JERICHO L. PETILLA')
        ->and($province->official_first_name)->toBe('CARLOS JERICHO')
        ->and($province->official_middle_initial)->toBe('L.')
        ->and($province->official_last_name)->toBe('PETILLA')
        ->and($province->bankBranch->bank->bank_name)->toBe('DBP')
        ->and($province->bankBranch->branch_name)->toBe('Tacloban')
        ->and($municipality->mayor_name)->toBe('JED C. GRANADOS')
        ->and($municipality->bankBranch->branch_name)->toBe('Carigara')
        ->and($barangay->chairman_name)->toBe('THE BARANGAY CHAIRPERSON')
        ->and($barangay->official_first_name)->toBeNull()
        ->and($barangay->official_last_name)->toBeNull()
        ->and($barangay->official_name)->toBe('THE BARANGAY CHAIRPERSON')
        ->and($barangay->bankBranch->bank->bank_name)->toBe('DBP')
        ->and($alangAlang->chairman_name)->toBe('JASMIN A. COLES')
        ->and($alangAlang->official_last_name)->toBe('COLES')
        ->and($kawayan->official_suffix)->toBe('SR.')
        ->and($kawayan->official_name)->toBe('RODOLFO J. ESPINA SR.')
        ->and($balangiga->official_first_name)->toBe('DANA FLYNCH')
        ->and($balangiga->official_last_name)->toBe('DE LIRA')
        ->and(Barangay::count())->toBe(4365);

    $province->update([
        'official_first_name' => 'Updated',
        'official_middle_initial' => null,
        'official_last_name' => 'Governor',
    ]);
    $municipality->update([
        'official_first_name' => 'Updated',
        'official_middle_initial' => null,
        'official_last_name' => 'Mayor',
        'official_suffix' => 'Jr.',
    ]);
    Log::spy();
    $this->seed([ProvinceSeeder::class, LocationDirectorySeeder::class]);

    expect(Barangay::count())->toBe(4365)
        ->and($barangay->fresh()->bank_branch_id)->toBe($barangay->bank_branch_id)
        ->and($province->fresh()->official_name)->toBe('Updated Governor')
        ->and($province->fresh()->governor_name)->toBe('Updated Governor')
        ->and($municipality->fresh()->official_name)->toBe('Updated Mayor Jr.')
        ->and($municipality->fresh()->mayor_name)->toBe('Updated Mayor Jr.');
    Log::shouldHaveReceived('warning')->once()->with(
        'Some location official names were preserved without structured name fields.',
        ['different_existing_names' => 2, 'incomplete_source_names' => 1],
    );
});
