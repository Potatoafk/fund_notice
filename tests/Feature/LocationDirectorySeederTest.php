<?php

use App\Models\Barangay;
use App\Models\Municipality;
use App\Models\Province;
use Database\Seeders\AllocationLevelSeeder;
use Database\Seeders\BankBranchSeeder;
use Database\Seeders\BankSeeder;
use Database\Seeders\LocationDirectorySeeder;
use Database\Seeders\MunicipalitySeeder;
use Database\Seeders\ProvinceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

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

    expect($province->governor_name)->toBe('CARLOS JERICHO L. PETILLA')
        ->and($province->bankBranch->bank->bank_name)->toBe('DBP')
        ->and($province->bankBranch->branch_name)->toBe('Tacloban')
        ->and($municipality->mayor_name)->toBe('JED C. GRANADOS')
        ->and($municipality->bankBranch->branch_name)->toBe('Carigara')
        ->and($barangay->chairman_name)->toBe('THE BARANGAY CHAIRPERSON')
        ->and($barangay->bankBranch->bank->bank_name)->toBe('DBP')
        ->and($alangAlang->chairman_name)->toBe('JASMIN A. COLES')
        ->and(Barangay::count())->toBe(4365);

    $this->seed(LocationDirectorySeeder::class);

    expect(Barangay::count())->toBe(4365)
        ->and($barangay->fresh()->bank_branch_id)->toBe($barangay->bank_branch_id);
});
