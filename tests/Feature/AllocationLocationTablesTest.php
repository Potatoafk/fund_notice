<?php

use App\Models\AllocationLevel;
use App\Models\Barangay;
use App\Models\Municipality;
use App\Models\Province;
use Database\Seeders\AllocationLevelSeeder;
use Database\Seeders\ProvinceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('allocation levels contain province municipality and barangay', function () {
    $this->seed(AllocationLevelSeeder::class);

    expect(AllocationLevel::query()->pluck('name')->all())
        ->toBe(['Province', 'Municipality', 'Barangay']);
});

test('location records do not require province or municipality foreign keys', function () {
    $provinceLevel = AllocationLevel::factory()->create(['name' => 'Province']);
    $municipalityLevel = AllocationLevel::factory()->create(['name' => 'Municipality']);
    $barangayLevel = AllocationLevel::factory()->create(['name' => 'Barangay']);

    $province = Province::factory()->create([
        'allocation_level_id' => $provinceLevel->id,
        'province_name' => 'Test Province',
        'governor_name' => 'Test Governor',
    ]);
    $municipality = Municipality::factory()->create([
        'allocation_level_id' => $municipalityLevel->id,
        'municipality_name' => 'Test Municipality',
        'mayor_name' => 'Test Mayor',
    ]);
    $barangay = Barangay::factory()->create([
        'allocation_level_id' => $barangayLevel->id,
        'barangay_name' => 'Test Barangay',
        'chairman_name' => 'Test Chairman',
    ]);

    expect($province->province_name)->toBe('Test Province');
    expect($municipality->municipality_name)->toBe('Test Municipality');
    expect($barangay->barangay_name)->toBe('Test Barangay');
});

test('province seeder creates the eastern visayas provinces', function () {
    $this->seed([
        AllocationLevelSeeder::class,
        ProvinceSeeder::class,
    ]);

    expect(Province::query()->pluck('province_name')->all())
        ->toEqualCanonicalizing([
            'Biliran',
            'Eastern Samar',
            'Leyte',
            'Northern Samar',
            'Southern Leyte',
            'Samar',
        ]);

    expect(Province::where('province_name', 'Biliran')->firstOrFail()->governor_name)
        ->toBe('Rogelio Espina');
    expect(Province::query()->count())->toBe(6);
});
